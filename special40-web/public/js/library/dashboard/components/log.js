// Utility function to generate user HTML
function generateUserHTML(user) {
    if (!user) return '';
    return `
        <div class="profileMinimal">
            <div class="avatar"><img src="${user.avatar}" alt=""></div>
            <div class="profile">
                <h5 class="name">${user.name}</h5>
            </div>
        </div>
    `;
}

// Populate log data into the log container
function populateLogData(data) {
    let html = '';
    console.log(data);
    $.each(data, function (index, log) {
        const user = getUserDetailsByID(log.by);
        const userHTML = generateUserHTML(user);
        const noteHTML = log.note ? `<p class="sText">${log.note}</p>` : '';

        html += `
            <li>
                <p class="bText sText">${log.event}</p>
                ${userHTML}
                <p class="sText">${log.on}</p>
                ${noteHTML}
            </li>
        `;
    });
    $("#logContainer").html(html);
}