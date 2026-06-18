let url = '/students/resume/add';
let photoURL = '';
let student = $.urlParam('id');
let resume = $.urlParam('resume');
let educationDetailsCounter = 0;
let englishCounter = 0;
let employmentCounter = 0;
$(".personalDetailsList").show();
if (resume !== 'new') {
    url = '/students/resume/update'
}

let editor = new Quill('#studentCvAboutMe', {
    debug: 'info',
    theme: 'snow',
    modules: {
        syntax: true,
        toolbar: '#toolbar-container'
    }
});
$("#updatePersonalDetails").on("click", function (e) {
    e.preventDefault();
    let data = {
        'data': getFormData('[studentPersonal]', 'key')
    };
    data['data']['student'] = student;
    data['data']['resume'] = resume;
    if (photoURL !== "") {
        data['data']['image'] = photoURL;
    }
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                if (resume === 'new') {
                    notify("success", "Success!", "Resume Created");
                    resume = data;
                    location.href = "/students/resume/edit?id=" + student + "&resume=" + resume;
                } else {
                    notify("success", "Success!", "Personal details updated");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
});

function deleteDetails(event, id, type, container) {
    axios({
        method: "post",
        url: "/students/resume/deleteData?resume=" + resume + "&type=" + type + "&id=" + id
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success() {
                notify("success", "Success!", "Deleted");
                refreshPageArea("#" + container);
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

$("#studentImageUpload").on('change', function () {
    let photo = $(this);
    let formData = new FormData();
    formData.append('photo', photo[0].files[0]);
    axios({
        method: "post",
        url: "/students/resume/uploadPhoto",
        data: formData,
        headers: {
            "Content-Type": "multipart/form-data"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                photoURL = data;
                console.log(data);
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
});

function addInterestDetails() {
    let html = `
       <li class="formBoxDiv">                                   
           <div class="formBox" style="display: flex">
               <div class="inputDiv lgDiv">
                   <label for="studentCvHobbiesAndInterests">Hobbies & Interests</label>
                   <input type="text" id="studentCvHobbiesAndInterests" name="studentCvHobbiesAndInterests" placeholder="" hobbies key="interest"/>
                   <span class="messageBox"></span>
               </div>
               <div class="inputDiv lgDiv">
                   <label for="studentCvLinkToFile">Link to file or video</label>
                   <input type="url" id="studentCvLinkToFile" name="studentCvLinkToFile" placeholder="" hobbies key="link"/>
                   <span class="messageBox"></span>
               </div>
               <div class="btnSection lgDiv">
                   <span></span>          
                   <button class="btn btn1 lgBtn" type="button" onclick="updateHobbyDetails(event)"><span>Update</span></button>              
               </div>
           </div>
       </li>
    `;
    $("#interestDetailsContainer").append(html);

}

function addSkillDetails() {
    let html = `
            <li class="formBoxDiv">                                    
                <div class="formBox" style="display: flex">
                    <div class="inputDiv lgDiv">
                        <label for="studentCvSkill">Skill</label>
                        <select name="studentCvSkill" id="studentCvSkill" skill key="skill">
                            <option value="">Select</option>
                            <option value="Digital skills">Digital skills</option>
                            <option value="Conferences and seminars">Conferences and seminars</option>
                            <option value="Creative works">Creative works</option>
                            <option value="Honours and awards">Honours and awards</option>
                            <option value="Management and leadership skills">Management and leadership skills</option>
                            <option value="Networks and memberships">Networks and memberships</option>
                            <option value="Organisational skills">Organisational skills</option>
                            <option value="Projects">Projects </option>
                            <option value="Publications">Publications </option>
                            <option value="Recommendations">Recommendations </option>
                            <option value="Social and political activities">Social and political activities</option>
                            <option value="Volunteering">Volunteering</option>
                            <option value="Other">Other</option>
                        </select>
                        <span class="messageBox"></span>
                    </div>
                    <div class="inputDiv lgDiv">
                        <label for="studentCvSkillLevel">Level</label>
                        <select name="studentCvSkillLevel" id="studentCvSkillLevel" skill key="level">
                            <option value="Beginner">Beginner</option>
                            <option value="Moderate">Moderate</option>
                            <option value="Good">Good</option>
                            <option value="Very good">Very good</option>
                            <option value="Excellent">Excellent</option>
                        </select>
                        <span class="messageBox"></span>
                    </div>
                    <div class="btnSection lgDiv">
                        <span></span>
                         <button class="btn btn1 lgBtn" type="button" onclick="updateSkillDetails(event)"><span>Update</span></button>
                    </div>
                </div>
            </li>
        `;
    $("#skillDetailsContainer").append(html);
}

function addLanguageDetails() {
    let html = `<li class="formBoxDiv">                             
                    <div class="formBox" style="display: flex">
                       <div class="inputDiv lgDiv">
                           <label for="studentCvLanguage">Language</label>
                           <input type="text" id="studentCvLanguage" language key="language" name="studentCvLanguage" placeholder=""/>
                           <span class="messageBox"></span>
                       </div>
                       <div class="inputDiv lgDiv">
                           <label for="studentCvLevel">Level</label>
                           <select name="studentCvLevel" id="studentCvLevel" language key="level">
                               <option value="intermediate (Low/Mid/High)">Intermediate(Low/Mid/High)</option>
                               <option value="Advanced Low">Advanced Low</option>
                               <option value="Advanced Mid">Advanced Mid</option>
                               <option value="Advanced High">Advanced High</option>
                           </select>
                           <span class="messageBox"></span>
                       </div>
                       <div class="btnSection lgDiv">
                           <span></span>
                             <button class="btn btn1 lgBtn" type="button" onclick="updateLanguageDetails(event)"><span>Update</span></button>
                       </div>
                   </div>
                </li>
`;
    $("#languageDetailsContainer").append(html);
}

function addEnglishDetails() {
    let html = `
                <li class="formBoxDiv" id="">                
                   <div class="formBox" style="display: flex">
                       <div class="inputDiv mdDiv">
                           <label for="studentEnglishProficiency">English Proficiency</label>
                           <select name="studentEnglishProficiency" id="studentEnglishProficiency" english key="exam">
                               <option value="IELTS">IELTS</option>
                               <option value="PTE">PTE</option>
                               <option value="TOEFL">TOEFL</option>
                               <option value="Not_Planning_To_Take_Any">Not Planning To Take Any</option>
                           </select>
                           <span class="messageBox" mode=""></span>
                       </div>
                       <div class="inputDiv mdDiv">
                           <label for="StudentDateOfExamination">Date of Examination</label>
                           <input type="date" id="StudentDateOfExamination" name="StudentDateOfExamination" placeholder="dd/mm/yy"  english key="date"/>
                           <span class="messageBox"></span>
                       </div>
                       <div class="formDiv lgDiv">
                           <div class="inputDiv mdDiv">
                               <label for="studentReading">Reading</label>
                               <input type="number" id="studentReading" name="studentReading" english key="reading"/>
                               <span class="messageBox"></span>
                           </div>
                           <div class="inputDiv mdDiv">
                               <label for="studentListening">Listening</label>
                               <input type="number" id="studentListening" name="studentListening" english key="listening"/>
                               <span class="messageBox"></span>
                           </div>
                           <div class="inputDiv mdDiv">
                               <label for="studentSpeaking">Speaking</label>
                               <input type="number" id="studentSpeaking" name="studentSpeaking"  english key="speaking"/>
                               <span class="messageBox"></span>
                           </div>
                           <div class="inputDiv mdDiv">
                               <label for="studentWriting">Writing</label>
                               <input type="number" id="studentWriting" name="studentWriting"  english key="writing"/>
                               <span class="messageBox"></span>
                           </div>
                           <div class="inputDiv mdDiv">
                               <label for="studentOverallScore">Overall Score</label>
                               <input type="number" id="studentOverallScore" name="studentOverallScore"  english key="overall"/>
                               <span class="messageBox"></span>
                           </div>
                           <div class="btnSection lgDiv">
                               <button class="btn btn1 lgBtn" type="button" onclick="updateEnglishDetails(event)"><span>Update</span></button>
                               <button class="btn iconBtn lgBtn"><span><i class="fi fi-rr-trash"></i></span></button>
                           </div>
                       </div>
                   </div>
                </li>
    `;
    englishCounter++;
    $("#englishDetailsContainer").append(html);
}

function addEmploymentDetails() {
    let html = `
        <li class="formBoxDiv">            
            <div class="formBox" style="display: flex">
                <div class="inputDiv lgDiv">
                    <label for="">Name of the Organisation</label>
                    <input type="text" id="studentNameOfTheOrganisation" name="studentNameOfTheOrganisation" placeholder=""  employment key="organization"/>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv lgDiv">
                    <label for="">Address</label>
                    <textarea name="OrganisationAddress" id="OrganisationAddress"   employment key="address"></textarea>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv mdDiv">
                    <label for="">Position</label>
                    <input type="text" id="employmentPosition" name="employmentPosition"  employment key="position"/>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv mdDiv">
                    <label for="">Experience</label>
                    <input type="number" id="employmentExperience" name="employmentExperience" placeholder="Number of years" pattern="[0-9]*" inputmode="numeric"  employment key="experience"/>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv lgDiv">
                    <label for="">Main activities & responsibilities</label>
                    <textarea name="studentMainActivitiesAndResponsibilities" id="studentMainActivitiesAndResponsibilities"  employment key="responsibilities"></textarea>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv mdDiv">
                    <label for="">Working From</label>
                    <input type="date" id="employmentWorkingFrom" name="employmentWorkingFrom" placeholder="dd/mm/yy"  employment key="from"/>
                    <span class="messageBox"></span>
                </div>
                <div class="inputDiv mdDiv">
                    <label for="">Working upto</label>
                    <input type="date" id="employmentWorkingUpto" name="employmentWorkingUpto" placeholder="dd/mm/yy"  employment key="upto"/>
                    <span class="messageBox"></span>
                </div>
                <div class="checkboxRow inputDiv lgDiv">                    
                    <ul>
                        <li>
                            <input id="employmentStillWorkingHere" name="employmentStillWorkingHere" type="checkbox" employment key="I_am_still_working_here" />
                            <label for="employmentStillWorkingHere">I'm still working here</label>
                        </li>
                    </ul>
                    <span class="messageBox"></span>
                </div>
                <div class="btnSection lgDiv">
                    <button class="btn btn1 lgBtn" type="button" onclick="updateEmploymentDetails(event)"><span>Update</span></button>
                    <button class="btn iconBtn lgBtn"><span><i class="fi fi-rr-trash"></i></span></button>
                </div>
            </div>
        </li>
    `;
    employmentCounter++;
    $("#employmentContainer").append(html);
}

function addEducationalDetails() {
    let html = `
                <li class="formBoxDiv" id="educationDetailscounter-${educationDetailsCounter}">
                   
                    <div class="formBox" style="display: flex">
                        <div class="inputDiv lgDiv">
                            <label for="">Level of Study</label>
                            <select name="studentLevelOfStudy" id="studentLevelOfStudy" educationDetails key="level">
                                <option value="Grade 10th">Grade 10th</option>
                                <option value="Grade 12th">Grade 12th</option>
                                <option value="Undergraduate Degree">Undergraduate Degree</option>
                                <option value="Postgraduate Degree">Postgraduate Degree</option>
                                <option value="Undergraduate Diploma">Undergraduate Diploma</option>
                                <option value="Postgraduate Diploma">Postgraduate Diploma</option>
                            </select>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv lgDiv">
                            <label for="">Name of Board</label>
                            <input type="text" id="studentNameOfBoard" name="studentNameOfBoard" educationDetails key="board"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv lgDiv">
                            <label for="">Name of the Institution / School Name</label>
                            <input type="text" id="studentNameOfTheInstitution" name="studentNameOfTheInstitution"  educationDetails key="institution"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv lgDiv">
                            <label for="">Course Name</label>
                            <input type="text" id="studentCourseName" name="studentCourseName"  educationDetails key="course"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">Country of Study</label>
                            <input type="text" id="studentCountryOfStudy" name="studentCountryOfStudy"  educationDetails key="country"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">State of Study</label>
                            <input type="text" id="studentStateOfStudy" name="studentStateOfStudy"  educationDetails key="state"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv lgDiv">
                            <label for="">City of Study
                            </label>
                            <input type="text" id="studentCityOfStudy" name="studentCityOfStudy"  educationDetails key="city"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">Score</label>
                            <input type="text" id="studentScore" name="studentScore"  educationDetails key="score"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">Backlogs</label>
                            <input type="number" id="studentBacklogs" name="studentBacklogs"  educationDetails key="backlogs"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv lgDiv">
                            <label for="">Primary Language of Instruction</label>
                            <input type="text" id="studentPrimaryLanguageOfInstruction" name="studentPrimaryLanguageOfInstruction" educationDetails key="primary_language"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">Start Date</label>
                            <input type="date" id="studentStartDate" name="studentStartDate" placeholder="dd/mm/yy"  educationDetails key="start_date"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="inputDiv mdDiv">
                            <label for="">End Date</label>
                            <input type="date" id="studentEndDate" name="studentEndDate" placeholder="dd/mm/yy"  educationDetails key="end_date"/>
                            <span class="messageBox"></span>
                        </div>
                        <div class="checkboxRow inputDiv lgDiv">
                            <ul>
                                <li>
                                    <input id="studentStillStudying" name="studentStillStudying" type="checkbox" educationDetails key="I_am_still_studying_here">
                                    <label for="studentStillStudying">I'm still studying here</label>
                                </li>
                            </ul>
                            <span class="messageBox"></span>
                        </div>
                        <div class="btnSection lgDiv">
                            <button class="btn btn1 lgBtn"  type="button" onclick="updateEducationDetails(event)"><span>Update</span></button>
                            <button class="btn iconBtn lgBtn"><span><i class="fi fi-rr-trash"></i></span></button>
                       </div>
                    </div>
                </li>
    `;
    educationDetailsCounter++;
    $("#educationDetailsContainer").append(html);
}

function updateAboutMe(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['aboutDetails'] = {
        'quill': editor.getContents(),
        'html': editor.root.innerHTML
    };
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "About updated");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateHobbyDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['interestDetails'] = {};
    formBoxDiv.find("[hobbies]").each(function () {
        const key = $(this).attr('key');
        formData['interestDetails'][key] = $(this).val();
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Hobby details added");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#interestDetailsContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateSkillDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['skillDetails'] = {};
    formBoxDiv.find("[skill]").each(function () {
        const key = $(this).attr('key');
        formData['skillDetails'][key] = $(this).val();
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Skill details added");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#skillDetailsContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateLanguageDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['languageDetails'] = {};
    formBoxDiv.find("[language]").each(function () {
        const key = $(this).attr('key');
        formData['languageDetails'][key] = $(this).val();
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Language details added");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#languageDetailsContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateEmploymentDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['employmentDetails'] = {};
    formBoxDiv.find("[employment]").each(function () {
        const key = $(this).attr('key');
        let value = $(this).val();
        if (key === 'I_am_still_working_here') {
            value = false;
            if ($(this).is(":checked")) {
                value = true;
            }
        }
        formData['employmentDetails'][key] = value;
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Experience details added");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#employmentContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateEnglishDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['englishDetails'] = {};
    formBoxDiv.find("[english]").each(function () {
        const key = $(this).attr('key');
        formData['englishDetails'][key] = $(this).val();
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Student updated");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#englishDetailsContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}

function updateEducationDetails(event) {
    const elem = $(event.target);
    const formBoxDiv = elem.closest('.formBoxDiv');
    let formData = {};
    if (resume === "new") {
        formData = getFormData('[studentPersonal]', 'key')
        if (photoURL !== "") {
            formData['image'] = photoURL;
        }
    }
    formData['student'] = student;
    formData['resume'] = resume;
    formData['educationDetails'] = {};
    formBoxDiv.find("[educationDetails]").each(function () {
        const key = $(this).attr('key');
        let value = $(this).val();
        if (key === 'I_am_still_studying_here') {
            value = !!$(this).is(":checked");
        }
        formData['educationDetails'][key] = value;
    });
    let data = {
        'data': formData
    };
    axios({
        method: "post",
        url: url,
        data: JSON.stringify(data),
        headers: {
            "Content-Type": "application/json"
        }
    }).then(function (response) {
        processAjaxReturnData(response.data, {
            success(data) {
                notify("success", "Success!", "Student education details added");
                if (resume === "new") {
                    resume = data;
                    location.href = "/students/resume/create?id=" + student + "&resume=" + resume;
                } else {
                    refreshPageArea("#educationDetailsContainer");
                }
            }
        });
    }).catch(function (response) {
        console.log(response);
    });
}


function showFormBox(event) {
    const elem = $(event.target);
    $("li .formBox").removeClass('formBoxIntro');
    const formBox = elem.closest('.formBoxDiv').find(".formBox");
    elem.show();
    formBox.addClass("formBoxIntro")
}
