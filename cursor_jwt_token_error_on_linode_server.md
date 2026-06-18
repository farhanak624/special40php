# JWT token error on Linode server
_Exported on 5/18/2026 at 16:53:48 GMT+5:30 from Cursor (3.4.16)_

---

**User**

in the linode server i am getting an error while loading the website admin.special40.com 
Token not found-/var/www/special40/admin/Library/Tools/JWTWrapper.php-100



---

**Cursor**

Tracing `JWTWrapper.php` near line 100 to see what triggers "Token not found" and what the server expects.



Checking how the admin JWT cookie is named and where admin auth runs.



Here’s what that error means in **your** codebase and what usually causes it on a server like Linode.

## What the error is

In `JWTWrapper::getPayload()`, **“Token not found”** is thrown when **no JWT cookie is present** in the request—before any signature or expiry check happens.

```84:104:c:\Users\geethuc\Desktop\special40-web\Library\Tools\JWTWrapper.php
    public static function getPayload(string $tokenName="", bool $throwException = true): array|bool
    {
        $token = static::getToken($tokenName);
        /*print_r(Authentication::$jwtSecret);exit();*/
        if ($token !== false) {
            try {
                return json_decode(json_encode(JWT::decode($token, new Key(Config::$jwtSecret,static::$algorithm))), true);
            } catch (Throwable $e) {
                if ($throwException) {
                    throw new Exception('Invalid token', ResponseCodes::$notAuthenticated['code'],$e);
                } else {
                    return false;
                }
            }
        } else {
            if ($throwException) {
                throw new Exception('Token not found', ResponseCodes::$notAuthenticated['code']);
            } else {
                return false;
            }
        }
    }
```

The token is read **only from `$_COOKIE`**:

```45:51:c:\Users\geethuc\Desktop\special40-web\Library\Tools\JWTWrapper.php
    private static function getToken(string $tokenName = ''): string|bool
    {
        if ($tokenName === '') {
            $tokenName = Config::getJWTTokenCookieName();
        }
        return $_COOKIE[$tokenName] ?? false;
    }
```

So on Linode, for that request, PHP never sees the expected cookie.

In this repo, the default cookie name is whatever `getJWTTokenCookieName()` returns for the default user type—here it’s keyed as **`student`** → **`f346nbrgsdergsdv34fg`**:

```19:34:c:\Users\geethuc\Desktop\special40-web\App\Models\Authentication\Config.php
    public static array $jwtTokenCookieNames = [
        'student' => 'f346nbrgsdergsdv34fg'
    ];
    ...
    public static function getJWTTokenCookieName($userType = 'student'): string
    {
        return Config::$jwtTokenCookieNames[$userType];
    }
```

(Your production `admin` tree may use different keys/names, but the logic is the same: missing cookie ⇒ “Token not found”.)

## Likely causes on `admin.special40.com`

1. **Not logged in (or session cookie never set)**  
   You’re opening a URL that **requires** auth while the browser has no login cookie. That’s normal until you hit a successful login that sets the cookie.

2. **Host-only cookie + wrong hostname**  
   On login, the app sets the cookie **without a `Domain`**, so it’s **scoped to the host you used when logging in**:

```51:53:c:\Users\geethuc\Desktop\special40-web\Library\Authentication\Authentication.php
        $expiryPeriod = time() + 60 * 60 * 24 * Config::$userTokenExpiryInDays;
        setcookie(Config::getJWTTokenCookieName($userType), $token, $expiryPeriod, '/', secure: true, httponly: true);
        return $details;
```

   So if you log in on **`www.special40.com`** (or bare **`special40.com`**) but then open **`admin.special40.com`**, the browser **will not** send that cookie → **`Token not found`** on the admin host.  
   **Fix approach:** log in **on `admin.special40.com`**, or change cookie `Domain` to **`.special40.com`** (code/deploy change) so all subdomains share it.

3. **`Secure` cookie but site not fully HTTPS**  
   The cookie is set with **`secure: true`**. If anything serves the admin site over plain HTTP, or mixed content / redirect issues, the cookie may never be stored or sent.  
   **Check:** URL bar is `https://admin.special40.com`, valid cert, no HTTP loop.

4. **Cookie blocked / third-party / browser settings**  
   Less common for first-party admin, but privacy extensions or “block all cookies” would produce the same symptom.

5. **Proxy strips or doesn’t forward `Cookie`**  
   Unusual for a normal nginx→php-fpm setup, but a misconfigured reverse proxy could drop headers.

The **`-/var/www/.../JWTWrapper.php-100`** part is just **where the exception was thrown** (often how your error handler formats “message - file - line”), not a separate filesystem error.

## What to verify quickly

- In the browser **DevTools → Application → Cookies** for **`https://admin.special40.com`**, see if a cookie named like **`f346nbrgsdergsdv34fg`** (or your server’s configured name) exists after login.
- Confirm you **log in on the exact admin host** you use afterward (`admin.special40.com` vs `www`).
- Confirm the site is **HTTPS** end-to-end.

If you tell me whether **even the login page** shows this error or only **after** opening `/dashboard` (or similar), and whether login runs on the **same** subdomain as the failing page, we can narrow it to cookie domain vs “protected route with no public login” vs HTTPS.

---

**User**

for me its showing a value named PHPSESSID on cockies



---

**Cursor**

Checking whether the app uses PHP sessions alongside JWT cookies.



**`PHPSESSID` and your login token are two different things.**

### What `PHPSESSID` is

Your front controller starts a PHP session:

```2:2:c:\Users\geethuc\Desktop\special40-web\public\index.php
session_start();
```

That creates the **`PHPSESSID`** cookie so PHP can store data in `$_SESSION` (e.g. quiz code uses `$_SESSION`). **That cookie does not carry your JWT** and **`JWTWrapper` does not read it**.

### What the app uses for “logged in”

Auth checks look for a **separate** cookie whose name comes from config (in your repo, for the default type, it’s **`f346nbrgsdergsdv34fg`**), set when login succeeds via `setcookie(...)` in `Authentication::createUserToken`.

So you can have **`PHPSESSID`** and still get **“Token not found”** if the **JWT cookie** is missing, wrong host, or blocked.

### What to check in DevTools

Under **Cookies → `https://admin.special40.com`** (or whatever host you use):

1. **`PHPSESSID`** — expected because of `session_start()`.
2. Look for a cookie whose **name** matches your JWT name (e.g. **`f346nbrgsdergsdv34fg`** on the copy that matches this repo).  
   - If it’s **only** `PHPSESSID`, you’re not logged in as far as JWT auth is concerned, or the login response never set that cookie (HTTPS/host/domain issues as in the earlier message).

**Summary:** Seeing `PHPSESSID` is normal; the admin auth error is about the **JWT cookie**, not the PHP session cookie.

---

**User**

No only one cookie is showng

---

**Cursor**

If DevTools only shows **one** cookie (almost certainly **`PHPSESSID`**), that matches **`Token not found`**: the app never has the **JWT cookie** on that host, so `$_COOKIE[...]` is empty for the auth token.

`JWTWrapper` only looks for the **named JWT cookie** (in your repo copy, something like **`f346nbrgsdergsdv34fg`**, from `Config::$jwtTokenCookieNames`). **`PHPSESSID` does not count** for login.

### Why you might only see `PHPSESSID`

1. **You haven’t successfully completed login on this exact site**  
   The JWT is set in **`Authentication::createUserToken()`** only after a successful login. Failed login, wrong password, or errors before that step → no JWT cookie.

2. **Login runs on another hostname**  
   The JWT is set with **`setcookie(...)` and no `Domain`**, so it’s tied to **the host where login happened**. If you log in on `www.special40.com` but open `admin.special40.com`, the browser will **not** send that cookie on admin → admin only sees whatever is set there (often just `PHPSESSID` from `session_start()`).

3. **`Set-Cookie` for the JWT is dropped**  
   Common causes: response isn’t **HTTPS** while the cookie uses **`Secure`**, or something strips response headers, or the login response never finishes (PHP error, redirect loop).

### What to do next (quick checks)

1. On **`admin.special40.com`**, open **DevTools → Network**, log in again, click the **login** request, open **Response headers**.  
   - Look for **`Set-Cookie`** containing your JWT cookie name (not only `PHPSESSID`).  
   - If there is **no** such `Set-Cookie`, the server never issued the token (logic/error before `setcookie`).  
   - If **`Set-Cookie` is there** but the cookie **never appears** under Application → Cookies, the browser rejected it (often **Secure** + not HTTPS, or wrong **domain/path**).

2. Confirm you’re testing **`https://admin.special40.com`** (not `http://`), because your code sets **`secure: true`**.

3. Prefer logging in **directly on** `admin.special40.com` if that’s where the admin app lives, so the JWT is created for that host.

So: **only one cookie = no JWT stored for that host**; fix is either successful login on that host + valid `Set-Cookie`, or align host/HTTPS/cookie `Domain` if you use multiple subdomains (that last part is a code/config change).

---

**User**

currently i have developed the new website in react but old was in php what changes i can do it on current react frontend to get access for the old admin page from new website.

---

**Cursor**

Here’s a concise picture of what your **React** app can do, given the **PHP** admin still uses an **HttpOnly JWT cookie** (not something React can read from `document.cookie`).

---

## 1. Simplest: treat the PHP admin as another “app” (link or redirect)

**Change on React:** add a normal link or button:

- `window.location.href = 'https://admin.special40.com/login'` (use your real path)

User signs in **on the admin host**; PHP sets the JWT cookie **for that host**; admin pages work. No need for React to store the token.

This avoids cross-origin cookie headaches and matches how your PHP app is written today.

---

## 2. “Open admin from React” after logging in on React

Two sub-patterns:

**A. User always logs in on PHP**  
React only redirects to admin login (same as (1)).

**B. User submits credentials from React**  
React calls your **existing PHP login** URL with:

- `fetch(..., { credentials: 'include' })`  
- PHP must answer with CORS:  
  - `Access-Control-Allow-Origin: https://your-react-origin` (exact origin, not `*`)  
  - `Access-Control-Allow-Credentials: true`

If login succeeds, PHP’s `Set-Cookie` for the JWT should be stored for **`admin.special40.com`**. Then React does:

- `window.location.href = 'https://admin.special40.com/...'`

Caveats: you need a **stable JSON/API-style login** response (not only an HTML redirect that fetch can’t follow like a browser), and CORS must be correctly configured on PHP. SameSite / HTTPS must be consistent.

---

## 3. One login for both `www` (React) and `admin` (PHP): cookie domain

Today, `setcookie` in PHP is **host-only** (no `Domain`), so a cookie set on `www` is **not** sent to `admin`, and vice versa.

**Server-side PHP change (conceptually):** set the JWT cookie with `Domain=.special40.com` (and still `Secure`, sensible `Path`, `HttpOnly`, `SameSite`).

Then:

- Login **once** on a host under `special40.com` can make the JWT visible to **`admin.special40.com`** on subsequent requests.

React **still** doesn’t read the cookie; the browser attaches it when you navigate to the admin URL.

---

## 4. What usually does *not* work well

- **iframe** embedding `admin` in React: often blocked (`X-Frame-Options`) and cookie behavior in iframes is painful.  
- Expecting React to “read” the JWT: it’s **HttpOnly** by design.  
- React on `localhost` or another domain (e.g. Netlify) calling production admin **without** proper CORS + credentials + HTTPS: cookie won’t behave like production.

---

## Practical recommendation

- **Minimal React work:** button “Admin” → full navigation to `https://admin.special40.com/.../login`.  
- **If you need a single branded login on React:** add **`credentials: 'include'`** login to PHP + CORS + then redirect to admin; optionally add **`.special40.com`** on the cookie so one login covers both sites.

If you share where React is hosted (exact URL) and the admin URL, we can say whether you’re same-site and whether (2) or (3) is the better fit—still without changing your repo, since you’re in Ask mode.

---

**User**

special40.com 
special40.com/admin/login 
this my current website that i hosted but
admin.special40.com is the old php application which is now i have opened

---

**Cursor**

Here’s how your setup fits together and what it implies.

## Two different “admins”

| Where | What it is |
|--------|------------|
| **`https://special40.com/admin/login`** | Your **new** site, same registrable domain as `special40.com`, usually a React route under one host. |
| **`https://admin.special40.com`** | The **old PHP** app on another host (`admin` subdomain). |

Browsers treat these as **different sites** for cookies: a cookie set for `special40.com` is **not** automatically sent to `admin.special40.com`, and vice versa, unless the cookie was set with **`Domain=.special40.com`** (and the PHP app actually does that).

So: **logging in on `special40.com/admin/login` does not log you in on `admin.special40.com`** unless you build an explicit bridge (shared cookie domain, SSO, or proxy).

---

## What you can do (practical options)

**1. Treat PHP admin as a separate product (simplest)**  
On the new site, add a clear action: **“Legacy admin”** or **“Open admin (PHP)”** that does a full navigation to:

`https://admin.special40.com/login`  
(or whatever the real PHP login path is)

Users sign in **again** on that host; the JWT cookie is set **for `admin.special40.com`** only. No React change besides links/copy.

**2. Same cookie on both (PHP change + maybe React)**  
On the **PHP** side, issue the JWT cookie with **`Domain=.special40.com`**. Then, after a successful login **on a host under `*.special40.com`**, the cookie can be sent to **`admin.special40.com`** too—but only if login actually happens through PHP on a host that sets that cookie. Your **new** login on React at `special40.com/admin/login` **does not** set that PHP JWT unless React calls PHP and PHP sets that cookie, or you use a single PHP login URL.

**3. One URL for users: reverse proxy**  
Serve the old PHP app **under** `special40.com` (e.g. nginx: `special40.com/old-admin/` → PHP). Then you have one origin for that part of the product; cookie and paths need to be aligned (more ops than code on React alone).

**4. Real SSO**  
Central auth (OAuth, custom token exchange, etc.); both new and old apps trust it. Larger project.

---

## Why you saw “Token not found” / only `PHPSESSID`

On **`admin.special40.com`**, the PHP app only trusts its **JWT cookie**. If you only use **`special40.com`**, you never get that cookie on **`admin.special40.com`**, so PHP correctly says **token not found**.

---

## Short recommendation

- If **`special40.com/admin/login`** is only the **new** app: use a **direct link** to **`https://admin.special40.com/...`** for anyone who must use the **old** PHP admin, and log in there.  
- If you need **one login** for both, you’ll need **server-side** changes (shared `Domain` cookie from PHP and/or login via PHP from the new site with CORS + `credentials`, or proxy/SSO)—not something the React UI alone can fix.

If you say whether **`special40.com/admin`** is purely React or already proxies to PHP, we can narrow to one approach (link-only vs cookie domain vs proxy).

