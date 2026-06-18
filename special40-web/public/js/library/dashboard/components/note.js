function generateUserHTML(user) {
    if (!user) return '';
    return `
        <div class="profileMinimal">
            <div class="avatar"><img src="${user.avatar}" alt=""></div>
            <div class="profile">
                <h5 class="name">${user.name}</h5>
                <p>${user.on}</p>
            </div>
        </div>
    `;
}

// Populate notes data into the notes container
function populateNotesData(data) {
    let html = '';
    console.log(data);
    $.each(data, function (index, note) {
        const user = getUserDetailsByID(note.creator);
        const userHTML = generateUserHTML(user);
        const noteHTML = `
            <div class="note" user="other">
                ${userHTML}
                <p class="noteText">${note.note}</p>
            </div>
        `;
        html += noteHTML;
    });

    $("#notesContainer").html(html);
}