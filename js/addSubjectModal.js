document.addEventListener('DOMContentLoaded', () => {
    const subjectTableBody = document.querySelector("#subjectTable tbody");
    const mainContainer = subjectTableBody.closest('.container-fluid') || document.body;

    const gradeSettingsModalHTML = `
    <div class="modal fade" id="gradeSettingsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header justify-content-center pt-4" style="background-color: #f8f9fa;">
                    <h5 class="modal-title fw-bold" style="font-size: 1.25rem; color: #0F8A33;">Gradesheet Configuration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    
                    <div class="mb-4 pb-3 border-bottom">
                        <label class="form-label text-dark fw-bold mb-1">Total Number of Students</label>
                        <div class="input-group input-group-lg">
                            <input type="number" id="total-students-count" class="form-control text-center fw-bold" value="40" min="1">
                            <span class="input-group-text bg-light text-secondary">rows</span>
                        </div>
                    </div>
                    
                    <div class="row g-4 mb-4">
                        
                        <div class="col-md-6">
                            <div class="setting-box setting-box-midterm p-3 border rounded h-100">
                                <h6 class="setting-title fw-bold mb-3" style="color: #0F8A33;">Midterm Components</h6>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="setting-label text-secondary">Number of Quizzes:</label>
                                    <input type="number" id="midterm-quiz-count" class="form-control form-control-sm text-center bg-white border" value="1" min="0" style="width: 70px;">
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="setting-label text-secondary">Number of Activities:</label>
                                    <input type="number" id="midterm-act-count" class="form-control form-control-sm text-center bg-white border" value="1" min="0" style="width: 70px;">
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <label class="setting-label text-dark fw-semibold">Final Exam:</label>
                                    <span class="fw-bold text-success">1</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="setting-box setting-box-finals p-3 border rounded h-100">
                                <h6 class="setting-title fw-bold mb-3" style="color: #0F8A33;">Finals Components</h6>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="setting-label text-secondary">Number of Quizzes:</label>
                                    <input type="number" id="finals-quiz-count" class="form-control form-control-sm text-center bg-white border" value="1" min="0" style="width: 70px;">
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="setting-label text-secondary">Number of Activities:</label>
                                    <input type="number" id="finals-act-count" class="form-control form-control-sm text-center bg-white border" value="1" min="0" style="width: 70px;">
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <label class="setting-label text-dark fw-semibold">Final Exam:</label>
                                    <span class="fw-bold text-success">1</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="save-settings-btn" class="btn w-100 py-2 fw-semibold shadow-sm" style="background-color: #0F8A33; border-color: #0F8A33; color: white;" data-bs-dismiss="modal">
                        Save Settings
                    </button>

                </div>
            </div>
        </div>
    </div>
    `;

    const deleteConfirmModalHTML = `
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to **remove** the subject with code **<span id="confirm-delete-code-display" class="fw-bold text-danger"></span>**?</p>
                    <p class="small text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirm-delete-btn" class="btn btn-danger">Yes, Remove Subject</button>
                </div>
            </div>
        </div>
    </div>
    `;
    
    const backConfirmModalHTML = `
    <div class="modal fade" id="backConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning"><i class="fas fa-exclamation-triangle me-2"></i> Unsaved Changes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Are you sure you want to go **back to the Subject List**?</p>
                    <p class="small text-danger fw-semibold">Any unsaved gradesheet data will be lost.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirm-back-btn" class="btn btn-warning">Proceed (Discard Changes)<?php header("Location: gradesheet.php");?></button>
                </div>
            </div>
        </div>
    </div>
    `;

    const existingDeleteConfirmModalElement = document.getElementById('deleteConfirmModal');
    if (!existingDeleteConfirmModalElement) {
        document.body.insertAdjacentHTML('beforeend', deleteConfirmModalHTML);
    }
    
    const existingBackConfirmModalElement = document.getElementById('backConfirmModal');
    if (!existingBackConfirmModalElement) {
        document.body.insertAdjacentHTML('beforeend', backConfirmModalHTML);
    }

    let currentRowBeingEdited = null;
    let currentSubjectCode = null;

    const editSubjectModalElement = document.getElementById('editSubjectModal');
    const editSubjectModal = editSubjectModalElement ? new bootstrap.Modal(editSubjectModalElement) : null;
    const updateSubjectBtn = document.getElementById('update-subject-btn');
    
    const updateConfirmModalElement = document.getElementById('updateConfirmModal');
    const updateConfirmModal = updateConfirmModalElement ? new bootstrap.Modal(updateConfirmModalElement) : null;
    const confirmUpdateBtn = document.getElementById('confirm-update-btn');
    const confirmSubjectCodeDisplay = document.getElementById('confirm-subject-code-display');

    const deleteConfirmModalElement = document.getElementById('deleteConfirmModal');
    const deleteConfirmModal = deleteConfirmModalElement ? new bootstrap.Modal(deleteConfirmModalElement) : null;
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    const confirmDeleteCodeDisplay = document.getElementById('confirm-delete-code-display');
    let currentRowBeingDeleted = null;

    const backConfirmModalElement = document.getElementById('backConfirmModal');
    const backConfirmModal = backConfirmModalElement ? new bootstrap.Modal(backConfirmModalElement) : null;
    const confirmBackBtn = document.getElementById('confirm-back-btn');
    let backToSubjectsCallback = null;

    const yearInput = document.getElementById('edit-year-input');
    const termInput = document.getElementById('edit-term-input');
    const codeInput = document.getElementById('edit-code-input');
    const subjectInput = document.getElementById('edit-subject-input');
    const studentsInput = document.getElementById('edit-students-input');
    const sectionInput = document.getElementById('edit-section-input');
    const professorInput = document.getElementById('edit-professor-input');

    const tbody = subjectTableBody; 

    tbody?.addEventListener('click', event => {
        const editButton = event.target.closest('[data-bs-target="#editSubjectModal"]');
        const deleteButton = event.target.closest('.delete-subject-btn'); 
        const clickedRow = event.target.closest('tr.subject-row');

        if (editButton) {
            const row = editButton.closest('tr');
            if (!row) return;

            currentRowBeingEdited = row;

            const cells = row.querySelectorAll('td');
            const sectionSpan = cells[5].querySelector('span');

            const yearText = cells[0].textContent.trim();
            const termText = cells[1].textContent.trim();
            const codeText = cells[2].textContent.trim();
            const subjectText = cells[3].textContent.trim();
            const studentsText = cells[4].textContent.trim();
            const sectionText = sectionSpan?.textContent.trim() || cells[5].textContent.trim();
            const professorText = cells[6]?.textContent.trim() || '';

            if(yearInput) yearInput.value = yearText;
            if(termInput) termInput.value = termText;
            if(codeInput) codeInput.value = codeText;
            if(subjectInput) subjectInput.value = subjectText;
            if(studentsInput) studentsInput.value = studentsText;
            if(sectionInput) sectionInput.value = sectionText;
            if(professorInput) professorInput.value = professorText;

            currentSubjectCode = codeText;
            
        } 
        
        else if (deleteButton) {
            const row = deleteButton.closest('tr');
            if (!row || !deleteConfirmModal) return;

            currentRowBeingDeleted = row;
            const subjectCodeToDelete = deleteButton.dataset.subjectCode;

            if (confirmDeleteCodeDisplay) confirmDeleteCodeDisplay.textContent = subjectCodeToDelete;
            deleteConfirmModal.show();
        }
        
        else if (clickedRow) {
            if (!event.target.closest('.text-end.pe-4')) {
                handleSubjectRowClick({ currentTarget: clickedRow });
            }
        }
    });

    if(updateSubjectBtn) {
        updateSubjectBtn.addEventListener('click', () => {
            if (!currentRowBeingEdited || !editSubjectModal || !updateConfirmModal || !codeInput) return;

            editSubjectModal.hide();
            if (confirmSubjectCodeDisplay) confirmSubjectCodeDisplay.textContent = codeInput.value.trim();
            updateConfirmModal.show();
        });
    }

    if(confirmUpdateBtn) {
        confirmUpdateBtn.addEventListener('click', async () => {
            if (!currentRowBeingEdited || !updateConfirmModal) return;
            if (!yearInput || !termInput || !codeInput || !subjectInput || !studentsInput || !sectionInput) return;

            const oldCode = currentSubjectCode;
            
            const newYear = yearInput.value.trim();
            const newTerm = termInput.value.trim();
            const newCode = codeInput.value.trim();
            const newSubject = subjectInput.value.trim();
            const newStudents = studentsInput.value.trim();
            const newSection = sectionInput.value.trim();
            const newProfessor = professorInput ? professorInput.value.trim() : '';

            try {
                const response = await fetch('update_subject.php', { 
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        old_code: oldCode,
                        new_year: newYear,
                        new_term: newTerm,
                        new_code: newCode,
                        new_title: newSubject,
                        new_section: newSection,
                        new_students: newStudents,
                        new_professor: newProfessor
                    })
                });

                const result = await response.json();

                if (!result.success) {
                    alert('Error updating subject in database: ' + result.message);
                    updateConfirmModal.hide();
                    return;
                }
                
                console.log(`[DB SUCCESS] Subject ${oldCode} successfully updated to ${newCode}.`);

            } catch (error) {
                console.error('Network or server error during subject update:', error);
                alert('A network error occurred while attempting to update the subject.');
                updateConfirmModal.hide();
                return;
            }

            const cells = currentRowBeingEdited.querySelectorAll('td');
            if (cells.length > 5) {
                cells[0].textContent = newYear;
                cells[1].textContent = newTerm;
                cells[2].textContent = newCode;
                cells[3].textContent = newSubject;
                cells[4].textContent = newStudents;

                cells[5].innerHTML = `<span class="badge-soft">${newSection}</span>`;
                cells[6].textContent = newProfessor;
            }

            const deleteButton = currentRowBeingEdited.querySelector('.delete-subject-btn');
            if (deleteButton) deleteButton.dataset.subjectCode = newCode;
            
            currentRowBeingEdited.setAttribute('data-code', newCode);
            currentRowBeingEdited.setAttribute('data-title', newSubject);

            updateConfirmModal.hide();

            currentRowBeingEdited = null;
            currentSubjectCode = null;

            console.log(`[UI SUCCESS] Subject ${newCode} updated in UI.`);
        });
    }

    if(confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', () => {
            if (!currentRowBeingDeleted || !deleteConfirmModal || !confirmDeleteCodeDisplay) return;

            const deletedCode = confirmDeleteCodeDisplay.textContent;
            
            currentRowBeingDeleted.remove();
            
            deleteConfirmModal.hide();

            currentRowBeingDeleted = null;
            
            console.log(`[SUCCESS] Subject ${deletedCode} removed from UI.`);
        });
    }
    
    if (confirmBackBtn) {
        confirmBackBtn.addEventListener('click', () => {
            if (backToSubjectsCallback) {
                backToSubjectsCallback();
            }
            if (backConfirmModal) {
                backConfirmModal.hide();
            }
        });
    }

    function loadScript(src) {
        return new Promise((resolve, reject) => {
            if (document.querySelector(`script[src="${src}"]`)) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.body.appendChild(script);
        });
    }

    const generateGradesheetHtml = (code, title) => {
    return `
    <div id="gradesheetView">

    <button id="backToSubjectsBtn" class="btn btn-secondary btn-sm mb-3">
            ← Back
    </button>

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
        <div>
            <h4 class="fw-bold m-0 text-dark">Edit Gradesheet</h4>
            <p class="text-muted mb-0 small">${code} • ${title}</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-white border bg-white btn-sm text-secondary shadow-sm"
                data-bs-toggle="modal" data-bs-target="#gradeSettingsModal">
                Grade Settings
            </button>

            <button id="saveRecordsBtn" class="btn btn-outline-success btn-sm px-3 shadow-sm">
                Save Records (Export Excel)
            </button>
            <button id="uploadToSupabaseBtn" class="btn btn-primary btn-sm px-3 shadow-sm">
        Upload to Cloud
    </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                <table class="table table-bordered align-middle mb-0" id="gradesheetTable">
                    <thead>
                        <tr>
                            <th class="text-center bg-light" rowspan="2" style="min-width: 200px;">STUDENT ID</th>
                            <th class="text-center bg-light" rowspan="2" style="min-width: 200px;">STUDENT NAME</th>
                            <th class="text-center header-midterms" colspan="4" id="midterm-main-header">MIDTERM PERIOD</th>
                            <th class="text-center header-finals" colspan="4" id="finals-main-header">FINAL PERIOD</th>
                            <th class="text-center bg-light" rowspan="2" style="width: 80px;">FINAL<br>RATING</th>
                            <th class="text-center bg-light" rowspan="2" style="width: 80px;">ACTION</th> </tr>
                        <tr id="sub-headers-row">
                            <th class="text-center bg-white">Quiz 1</th>
                            <th class="text-center bg-white">Act 1</th>
                            <th class="text-center bg-white">Exam</th>
                            <th class="text-center text-primary bg-light fw-bold">Grade</th>

                            <th class="text-center bg-white">Quiz 1</th>
                            <th class="text-center bg-white">Act 1</th>
                            <th class="text-center bg-white">Exam</th>
                            <th class="text-center text-success bg-light fw-bold">Grade</th>
                        </tr>
                    </thead>

                    <tbody id="gradesheet-body"></tbody>
                </table>
            </div>
        </div>
    </div>

    </div>
    `;
    };

    function calculateMidterm(row) {
        let quizScores = [];
        let actScores = [];
        let examScore = 0;

        row.querySelectorAll('input[data-col-type="mQuiz"]').forEach(q => {
            if (q.value !== "") quizScores.push(parseFloat(q.value));
        });

        row.querySelectorAll('input[data-col-type="mAct"]').forEach(a => {
            if (a.value !== "") actScores.push(parseFloat(a.value));
        });

        const examInput = row.querySelector('input[data-col-type="mExam"]');
        if (examInput && examInput.value !== "") {
            examScore = parseFloat(examInput.value);
        }

        const quizAvg = quizScores.length ? (quizScores.reduce((a, b) => a + b, 0) / quizScores.length) : 0;
        const actAvg = actScores.length ? (actScores.reduce((a, b) => a + b, 0) / actScores.length) : 0;

        const midtermGrade = (quizAvg * 0.20) + (actAvg * 0.30) + (examScore * 0.50);

        row.querySelector('[data-col-type="mGrade"]').textContent = midtermGrade.toFixed(2);
    }

    function calculateFinals(row) {
        let quizScores = [];
        let actScores = [];
        let examScore = 0;

        row.querySelectorAll('input[data-col-type="fQuiz"]').forEach(q => {
            if (q.value !== "") quizScores.push(parseFloat(q.value));
        });

        row.querySelectorAll('input[data-col-type="fAct"]').forEach(a => {
            if (a.value !== "") actScores.push(parseFloat(a.value));
        });

        const examInput = row.querySelector('input[data-col-type="fExam"]');
        if (examInput && examInput.value !== "") {
            examScore = parseFloat(examInput.value);
        }

        const quizAvg = quizScores.length ? (quizScores.reduce((a, b) => a + b, 0) / quizScores.length) : 0;
        const actAvg = actScores.length ? (actScores.reduce((a, b) => a + b, 0) / actScores.length) : 0;

        const finalsGrade = (quizAvg * 0.20) + (actAvg * 0.30) + (examScore * 0.50);

        row.querySelector('[data-col-type="fGrade"]').textContent = finalsGrade.toFixed(2);
    }

    function calculateFinalRating(row) {
        const m = parseFloat(row.querySelector('[data-col-type="mGrade"]').textContent) || 0;
        const f = parseFloat(row.querySelector('[data-col-type="fGrade"]').textContent) || 0;

        const finalRating = (m + f) / 2;

        row.querySelector('.final-grade-col').textContent = finalRating.toFixed(2);
    }

    const handleGradeInput = (e) => {
        if (!e.target.classList.contains("grade-input")) return;

        const row = e.target.closest("tr");
        calculateMidterm(row);
        calculateFinals(row);
        calculateFinalRating(row);
    };

    function generateExcelFromGradesheet() {
        if (typeof XLSX === 'undefined') {
            console.error("XLSX library not loaded. Cannot generate Excel.");
            alert("The Excel generation library is still loading. Please wait a moment and try again.");
            return;
        }
        
        const table = document.getElementById("gradesheetTable");
        const gradesheetBody = document.getElementById("gradesheet-body");
        
        const subjectInfoElement = document.querySelector('#gradesheetView p.text-muted');
        let courseCode = "Gradesheet";
        
        if (subjectInfoElement) {
            const subjectText = subjectInfoElement.textContent.trim();
            courseCode = subjectText.split('•')[0].trim().replace(/[^a-zA-Z0-9_]/g, '');
        }

        const inputs = []; 

        gradesheetBody.querySelectorAll('tr').forEach(row => {
            row.querySelectorAll('td').forEach(cell => {
                const input = cell.querySelector('input[type="number"], input[type="text"]');
                
                if (input) {
                    inputs.push({ parent: cell, element: input });
                    const valueNode = document.createTextNode(input.value);
                    cell.replaceChild(valueNode, input);
                }
            });
        });

        try {
            const workbook = XLSX.utils.table_to_book(table, { sheet: "Gradesheet" });
            const sheet = workbook.Sheets["Gradesheet"];
            
            for (const cellAddress in sheet) {
                if (cellAddress.startsWith('A') && cellAddress.length > 1) {
                    const cell = sheet[cellAddress];
                    if (cell && cell.v) {
                         cell.t = 's'; 
                         cell.z = '@'; 
                    }
                }
            }

            const excelFile = XLSX.write(workbook, {
                bookType: "xlsx",
                type: "array",
                cellStyles: true 
            });

            const blob = new Blob([excelFile], { type: "application/octet-stream" });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            
            a.download = `${courseCode.toLowerCase()}.xlsx`;
            
            a.click();
            URL.revokeObjectURL(url);
        } catch (error) {
            console.error("Error generating Excel file:", error);
        }

        inputs.forEach(item => {
            const textNode = item.parent.firstChild;
            item.parent.removeChild(textNode);
            item.parent.appendChild(item.element);
        });
    }

    function extractGradesheetData(subjectCode) {
        const table = document.getElementById("gradesheetTable");
        if (!table) return null;

        const allData = [];
        const headers = [];
        const headerRows = table.querySelectorAll('thead tr');

        const topHeaders = headerRows[0].querySelectorAll('th');
        const subHeaders = headerRows[1].querySelectorAll('th');
        
        headers.push(topHeaders[0].textContent.trim());
        headers.push(topHeaders[1].textContent.trim());
        
        subHeaders.forEach(th => {
            const text = th.textContent.trim().replace(/\s+/g, ' ');
            if (!['FINAL RATING', 'ACTION', 'FINAL RATING ACTION'].includes(text.toUpperCase())) {
                headers.push(text.replace(/<br>/g, ' '));
            }
        });

        allData.push(headers);
        
        table.querySelectorAll('#gradesheet-body tr').forEach(row => {
            const rowData = [];
            row.querySelectorAll('td').forEach(cell => {
                const input = cell.querySelector('input');
                const calculatedDisplay = cell.querySelector('.grade-display, .final-grade-col');
                const isActionButton = cell.querySelector('.gradesheet-copy-btn');
                
                if (isActionButton) {
                    rowData.push('N/A');
                } else if (input) {
                    rowData.push(input.value.trim() || '0');
                } else if (calculatedDisplay) {
                    rowData.push(calculatedDisplay.textContent.trim() || '0');
                } else {
                    rowData.push(cell.textContent.trim());
                }
            });
            
            if (rowData.length > 0) {
                rowData.pop();
                allData.push(rowData);
            }
        });

        return allData;
    }
    
    const uploadGradesheetToServer = async () => {
        const subjectInfoElement = document.querySelector('#gradesheetView p.text-muted');
        const subjectInfo = subjectInfoElement ? subjectInfoElement.textContent.trim() : 'GRADESHEET';
        
        const gradesheetDataArray = extractGradesheetData(subjectInfo);
        if (!gradesheetDataArray || gradesheetDataArray.length <= 1) { 
            alert("No gradesheet data to upload.");
            return;
        }

        const csvContent = gradesheetDataArray.map(e => e.join(",")).join("\n");
        
        let courseCode = 'gradesheet';
        if (subjectInfoElement) {
            const subjectText = subjectInfoElement.textContent.trim();
            courseCode = subjectText.split('•')[0].trim().replace(/[^a-zA-Z0-9_]/g, '');
        }

        const fileName = `${courseCode.toLowerCase()}.csv`;
        
        const gradesheetBlob = new Blob([csvContent], { type: 'text/csv' });
        
        const formData = new FormData();
        formData.append('excelFile', gradesheetBlob, fileName); 

        console.log(`[CLIENT DEBUG] Attempting to upload gradesheet with filename: ${fileName}`);

        try {
            const response = await fetch('upload_handler.php', {
                method: 'POST',
                body: formData 
            });

            const result = await response.json();

            if (result.success) {
                console.log('Upload Success:', result);
                
                alert(`Gradesheet data uploaded successfully via PHP to Supabase.
                    Client-Requested Filename: ${fileName}
                    Server Storage Path: ${result.storagePath || 'Not provided by server'}`);
                
            } else {
                console.error('Upload Failed:', result.message);
                alert(`Failed to upload to Supabase via PHP: ${result.message}`);
            }
        } catch (e) {
            console.error('Network Error during PHP Upload:', e);
            alert('A network error occurred while attempting to upload the gradesheet via PHP.');
        }
    };
    
    const handleSaveSettings = () => { 
        const totalStudents = parseInt(document.getElementById("total-students-count").value);
        const mQuiz = parseInt(document.getElementById("midterm-quiz-count").value);
        const mAct = parseInt(document.getElementById("midterm-act-count").value);
        const fQuiz = parseInt(document.getElementById("finals-quiz-count").value);
        const fAct = parseInt(document.getElementById("finals-act-count").value);

        const gradesheetTbody = document.getElementById("gradesheet-body");
        const subHeadersRow = document.getElementById("sub-headers-row");

        let headerHTML = "";

        for (let i = 1; i <= mQuiz; i++) {
            headerHTML += `<th class="text-center text-secondary bg-white">Quiz ${i}</th>`;
        }
        for (let i = 1; i <= mAct; i++) {
            headerHTML += `<th class="text-center text-secondary bg-white">Act ${i}</th>`;
        }
        headerHTML += `<th class="text-center text-secondary bg-white">Exam</th>`;
        headerHTML += `<th class="text-center text-primary bg-light fw-bold">Grade</th>`;

        for (let i = 1; i <= fQuiz; i++) {
            headerHTML += `<th class="text-center text-secondary bg-white">Quiz ${i}</th>`;
        }
        for (let i = 1; i <= fAct; i++) {
            headerHTML += `<th class="text-center text-secondary bg-white">Act ${i}</th>`;
        }
        headerHTML += `<th class="text-center text-secondary bg-white">Exam</th>`;
        headerHTML += `<th class="text-center text-success bg-light fw-bold">Grade</th>`;
        
        subHeadersRow.innerHTML = headerHTML;

        document.getElementById("midterm-main-header").setAttribute("colspan", mQuiz + mAct + 2);
        document.getElementById("finals-main-header").setAttribute("colspan", fQuiz + fAct + 2);

        gradesheetTbody.innerHTML = "";

        for (let i = 0; i < totalStudents; i++) {
            let row = `<tr>`;

            row += `
                <td><input type="text" class="form-control form-control-sm text-center studentID-input"></td>
                <td><input type="text" class="form-control form-control-sm text-center name-input"></td>
            `;

            for (let q = 1; q <= mQuiz; q++) {
                row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="mQuiz" data-index="${q}"></td>`;
            }
            for (let a = 1; a <= mAct; a++) {
                row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="mAct" data-index="${a}"></td>`;
            }
            row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="mExam"></td>`;
            row += `<td class="text-center fw-bold text-dark bg-light grade-display" data-col-type="mGrade">0</td>`;

            for (let q = 1; q <= fQuiz; q++) {
                row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="fQuiz" data-index="${q}"></td>`;
            }
            for (let a = 1; a <= fAct; a++) {
                row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="fAct" data-index="${a}"></td>`;
            }
            row += `<td><input type="number" class="form-control form-control-sm text-center grade-input" data-col-type="fExam"></td>`;
            row += `<td class="text-center fw-bold text-dark bg-light grade-display" data-col-type="fGrade">0</td>`;

            row += `<td class="text-center fw-bold text-primary final-grade-col">0</td>`;
            
            row += `<td class="text-center">
                        <button class="btn btn-sm btn-outline-info gradesheet-copy-btn">
                            COPY
                        </button>
                    </td>`;

            row += `</tr>`;
            gradesheetTbody.innerHTML += row;
        }
        gradesheetTbody.querySelectorAll('tr').forEach(row => {
            calculateMidterm(row);
            calculateFinals(row);
            calculateFinalRating(row);
        });
    };
    
    const handleGradesheetCopy = (event) => {
        const copyButton = event.target.closest('.gradesheet-copy-btn');
        if (!copyButton) return;

        const row = copyButton.closest('tr');
        if (!row) return;

        let dataToCopy = [];

        const studentInputs = row.querySelectorAll('.studentID-input, .name-input');
        studentInputs.forEach(input => dataToCopy.push(input.value.trim()));

        row.querySelectorAll('input[data-col-type], .grade-display, .final-grade-col').forEach(element => {
            if (element.tagName === 'INPUT') {
                dataToCopy.push(element.value.trim() || '0');
            } else {
                dataToCopy.push(element.textContent.trim() || '0');
            }
        });
        
        const finalString = dataToCopy.filter(s => s !== "").join(' | ');

        navigator.clipboard.writeText(finalString)
            .then(() => {
                console.log(`[SUCCESS] Gradesheet data copied: ${finalString}`);
                const originalText = copyButton.innerHTML;
                copyButton.innerHTML = `<i class="fas fa-check"></i>`;
                copyButton.classList.remove('btn-outline-info');
                copyButton.classList.add('btn-success');

                setTimeout(() => {
                    copyButton.innerHTML = originalText;
                    copyButton.classList.remove('btn-success');
                    copyButton.classList.add('btn-outline-info');
                }, 1500); 
            })
            .catch(err => {
                console.error('Failed to copy text: ', err);
                alert("⚠️ Failed to copy gradesheet data. Your browser may not support this feature.");
            });
    };
    
    const navigateBackToSubjects = () => {
        document.getElementById('gradesheetView')?.remove();
        document.getElementById('gradeSettingsModal')?.remove(); 
        document.getElementById('backConfirmModal')?.remove();

        const subjectManagerHeader = document.querySelector('.d-flex.justify-content-between.align-items-center.mb-4');
        const subjectManagerCard = document.querySelector('.card.mb-5');

        if (subjectManagerHeader) subjectManagerHeader.style.display = '';
        if (subjectManagerCard) subjectManagerCard.style.display = '';
        
        document.body.insertAdjacentHTML('beforeend', backConfirmModalHTML);
    };
    
    const handleBackButtonClick = (event) => {
        const backBtn = event.target.closest('#backToSubjectsBtn');
        if (!backBtn) return;
        
        if (backConfirmModal) {
             backConfirmModal.show();
        } else {
            navigateBackToSubjects();
        }
    };


    const handleSubjectRowClick = (event) => {
        const row = event.currentTarget;
        const subjectCode = row.getAttribute('data-code');
        const subjectTitle = row.getAttribute('data-title');

        if (!subjectCode || !subjectTitle) {
            console.error("Missing data-code or data-title on row.");
            return;
        }

        const subjectManagerHeader = document.querySelector('.d-flex.justify-content-between.align-items-center.mb-4');
        const subjectManagerCard = document.querySelector('.card.mb-5');

        if (subjectManagerHeader) subjectManagerHeader.style.display = 'none';
        if (subjectManagerCard) subjectManagerCard.style.display = 'none';
        
        document.getElementById('gradesheetView')?.remove();
        document.getElementById('gradeSettingsModal')?.remove(); 
        document.getElementById('backConfirmModal')?.remove(); 

        mainContainer.insertAdjacentHTML('beforeend', backConfirmModalHTML); 
        mainContainer.insertAdjacentHTML('beforeend', generateGradesheetHtml(subjectCode, subjectTitle));
        mainContainer.insertAdjacentHTML('beforeend', gradeSettingsModalHTML); 
        
        backToSubjectsCallback = navigateBackToSubjects;
        
        handleSaveSettings();

        const backToSubjectsBtn = document.getElementById("backToSubjectsBtn");
        if (backToSubjectsBtn) {
            backToSubjectsBtn.removeEventListener("click", navigateBackToSubjects);
            backToSubjectsBtn.removeEventListener("click", handleBackButtonClick);
            
            backToSubjectsBtn.addEventListener("click", handleBackButtonClick);
        }
        
        const saveSettingsBtn = document.getElementById("save-settings-btn");
        if (saveSettingsBtn) {
             saveSettingsBtn.removeEventListener("click", handleSaveSettings); 
             saveSettingsBtn.addEventListener("click", handleSaveSettings);
        }
        
        Promise.all([
            loadScript("https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"),
        ]).then(() => {
            console.log("External scripts loaded successfully.");
            
            const saveRecordsBtn = document.getElementById("saveRecordsBtn");
            if (saveRecordsBtn) {
                saveRecordsBtn.removeEventListener("click", generateExcelFromGradesheet); 
                saveRecordsBtn.addEventListener("click", generateExcelFromGradesheet);
                console.log("Save Records button listener attached.");
            }

            const uploadToSupabaseBtn = document.getElementById("uploadToSupabaseBtn");
            if (uploadToSupabaseBtn) {
                uploadToSupabaseBtn.removeEventListener("click", uploadGradesheetToServer);
                uploadToSupabaseBtn.addEventListener("click", uploadGradesheetToServer);
                console.log("Upload to Supabase button listener attached (via PHP).");
            }
            
        }).catch(err => console.error("Failed to load Gradesheet scripts:", err));
    };
    
    document.addEventListener("input", handleGradeInput);
    
    document.addEventListener("click", handleGradesheetCopy);
    

    document.getElementById('save-new-subject')?.addEventListener('click', async () => {
        const year = document.getElementById('new-year').value.trim();
        const term = document.getElementById('new-term').value.trim();
        const code = document.getElementById('new-code').value.trim();
        const title = document.getElementById('new-title').value.trim();
        const students = document.getElementById('new-students').value.trim();
        const section = document.getElementById('new-section').value.trim();
        const professor = document.getElementById('new-professor').value.trim();

        if (!year || !term || !code || !title || !students || !section) {
            alert("ERROR: Please fill in all required fields: Year, Term, Code, Title, Students, and Section.");
            return;
        }

        let isDbSuccess = false;
        try {
            const response = await fetch('upload_handler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ year, term, code, title, section, students, professor })
            });

            const result = await response.json();

            if (result.success) {
                alert('Subject saved successfully!');
                isDbSuccess = true;
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error(error);
            alert('An error occurred while saving the subject.');
        }
        
        if (!isDbSuccess) {
            return;
        }

        if (!tbody) {
             console.error("CRITICAL ERROR: Table body (#subjectTable tbody) was not found. Cannot add new row.");
             alert("CRITICAL ERROR: Cannot find the subject list. Check console for details.");
             return;
        }

        const newRowHTML = `
            <tr class="subject-row clickable" data-code="${code}" data-title="${title}">
                <td class="ps-4 fw-medium text-secondary">${year}</td>
                <td class="fw-semibold text-dark">${term}</td>
                <td class="fw-medium text-secondary">${code}</td>
                <td>${title}</td>
                <td class="fw-medium text-secondary">${students}</td>
                <td><span class="badge-soft">${section}</span></td>
                <td class="fw-medium text-secondary">${professor}</td> <td class="text-end pe-4">
                    <button class="btn btn-sm btn-white text-warning edit-subject-btn" data-bs-toggle="modal" data-bs-target="#editSubjectModal">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-white text-danger delete-subject-btn" data-subject-code="${code}">
                        <i class="fas fa-trash-alt"></i> Remove
                    </button>
                </td>
            </tr>
        `;
        
        tbody.insertAdjacentHTML('beforeend', newRowHTML);

        document.getElementById('new-year').value = '';
        document.getElementById('new-term').value = '';
        document.getElementById('new-code').value = '';
        document.getElementById('new-title').value = '';
        document.getElementById('new-students').value = '';
        document.getElementById('new-section').value = '';
        document.getElementById('new-professor').value = '';

        const addSubjectModalElement = document.getElementById('addSubjectModal');
        if (addSubjectModalElement) {
            const addSubjectModal = bootstrap.Modal.getInstance(addSubjectModalElement) || new bootstrap.Modal(addSubjectModalElement);
            addSubjectModal.hide();
        }
        
        console.log(`[SUCCESS] Subject ${code} added to UI.`);
    });
    
});