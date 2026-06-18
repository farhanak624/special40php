function showNotificationCount(data){
    let reminders = data['reminders'];
    let notifications = data['notifications'];
    let notificationCounts = reminders.length + notifications.length;
    let indicator = $("#notificationIndicatorIcon");
    let $notificationAlert = $(".notificationAlert");
    if (notificationCounts > 0) {
        $notificationAlert.addClass("notificationAlertShow");
        $notificationAlert.text(notificationCounts);
        $notificationAlert.attr("data-count", notificationCounts);
        indicator.addClass("fi-rr-bell-ring");
    } else {
        $notificationAlert.removeClass("notificationAlertShow");
        $notificationAlert.text("");
        $notificationAlert.attr("data-count", 0);
        indicator.removeClass("fi-rr-bell-ring");
    }
}
function showNotifications(data) {
    let reminders = data['reminders'];
    let infoNotifications = data['info'];
    let notificationCounts = reminders.length + infoNotifications.length;
    if (notificationCounts === 0) {
        return false;
    }
    let i = 0
    $.each(reminders, function (index, reminder) {
        let url = '';
        if(reminder['url']){
            url = reminder['url'];
        }
        let mode = 'warning';
        if(reminder['type'] === 'meeting_missed'){
            mode = 'error';
        }
        let close = 'click';
        if(reminder['notification_close']){
            close = reminder['notification_close'];
        }
        showTopNotification(mode,reminder['title'], reminder['body'], url,close)
        console.log('reminder - ',i);
        console.log(reminder);
        i++;
    });
    $.each(infoNotifications, function (index, notificationItem) {
        let url = '';
        if(notificationItem['url']){
            url = notificationItem['url'];
        }
        let close = 'click';
        if(notificationItem['notification_close']){
            close = notificationItem['notification_close'];
        }
        showTopNotification('info',notificationItem['title'], notificationItem['body'], url,close)
    });
    closeAutoCloseNotifications();
}

function checkNotifications(){
    let lastNotificationCheck = localStorage.getItem('lastNotificationCheck');
    if (lastNotificationCheck) {
        lastNotificationCheck = JSON.parse(lastNotificationCheck);
        let lastNotificationCheckTime = moment(lastNotificationCheck['time']);
        let currentTime = moment();
        let diff = currentTime.diff(lastNotificationCheckTime, 'minutes');
        if (diff < 15) {
            return false;
        }
    }
    axios({
        method: "get",
        url: "/notifications/getDesktopNotifications",
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                console.log(data);
                window.localStorage.setItem('lastNotificationCheck', JSON.stringify({
                    'time': moment().format('YYYY-MM-DD HH:mm:ss')
                }));
                showNotifications(data);
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}
function showTopNotification(mode,title,message,url="",close="click") {
    let selector = null;
    switch (mode) {
        case "error":
            selector = "[topPopUpError]";
            break;
        case "success":
            selector = "[topPopUpSuccess]";
            break;
        case "warning":
            selector = "[topPopUpWarning]";
            break;
        case "info":
            selector = "[topPopUpInfo]";
            break;
    }
    $("body").addClass("bodyIntro");
    const element = $(selector);
    let clone = element.clone();
    clone.addClass("popupShow");
    clone.find(".title").text(title);
    clone.find(".text").text(message);
    clone.css("display", "flex")
    if(close === "auto"){
        clone.addClass("autoClose");
    }
    selector = selector.replace("[", "");
    selector = selector.replace("]", "");
    clone.removeAttr(selector);
    if(url !== "") {
        clone.find(".link").attr("href", url);
        clone.find(".link").show();
    }
    let container = $("#topNotificationMessageContainer");
    container.append(clone);
}
function closeAutoCloseNotifications(){
    let autoCloseNotifications = $("#topNotificationMessageContainer").find(".autoClose");
    if(autoCloseNotifications.length === 0){
        return false;
    }
    let seconds = 40;
    setInterval(function() {
        autoCloseNotifications.each(function(){
            let elem = $(this);
            let closeButton = elem.find(".popupCloseTopNotification");
            closeButton.find(".autoCloseTimerContainer").text(`${seconds}`);
            closeButton.find(".autoCloseTimerContainer").show();
        });
        seconds--;
    },990);
    setTimeout(function() {
        autoCloseNotifications.find(".popupCloseTopNotification").trigger("click");
    },40000);
}

$(document).on('click', '.popupCloseTopNotification', function (e) {
    e.preventDefault();
    let elem = $(this);
    elem.closest(".popup").removeClass("popupShow");
    elem.closest(".popup").remove();
});

/*
setInterval(function () {

    checkNotifications();
}, 900000);
checkNotifications();*/
