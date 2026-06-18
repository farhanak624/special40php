function getUserDetailsByID(user) {
    let userData = '';
    $.each(userList, function (id, data) {
        if (id === user) {
            userData = data;
            return false;
        }
    });
    return userData;
}

