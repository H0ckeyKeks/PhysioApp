document.addEventListener("DOMContentLoaded", function()

{
    const patientSelect = document.querySelector('#report_patient');
    const treatmentSelect = document.querySelector('#report_treatment');
    const patientInfo = document.querySelector('#patient-info');

    if (!patientSelect || !treatmentSelect){
        return;
    }
    // Prevent AJAX from running during submit
    let isSubmitting = false;

    // Function for loading patient data (AJAX request)
    function loadPatientData(patientId){
        if(isSubmitting){
            return;
        }

        fetch(`/report/ajax/patient/${patientId}/details`)
            .then(response => response.json())
            .then(data => {
                patientInfo.style.display = "block";

                // Fill patient data
                document.getElementById('patient-fullname').textContent = `${data.name} ${data.surname}`;
                document.getElementById('patient-dob').textContent = data.dateOfBirth;
                document.getElementById('patient-address').textContent = `${data.street} ${data.streetNumber}, ${data.zipcode} ${data.city}`;
                document.getElementById('patient-phone').textContent = data.telephone;
                document.getElementById('patient-email').textContent = data.email;
                document.getElementById('patient-insurance').textContent = data.healthInsurance;
                document.getElementById('patient-insurance-number').textContent = data.insuranceNumber;
            })

            .catch(error => {
                console.error('Fehler beim Laden der Patientendaten:', error);
                alert('Fehler beim Laden der Patientendaten');
            });
    }


    // Function to load treatments (AJAX request)
    function loadTreatments(patientId) {
        if(isSubmitting){
            return;
        }

        console.log('🔵 loadTreatments aufgerufen mit ID:', patientId);
        let currentTreatmentId = treatmentSelect.value;
        console.log('🔵 Aktuell ausgewähltes Treatment:', currentTreatmentId);

        if(!currentTreatmentId){
            const selectedOption = treatmentSelect.querySelector('option[selected]');
            if(selectedOption){
                currentTreatmentId = selectedOption.value;
                console.log('🟡 Treatment aus selected Option:', currentTreatmentId);
            }
        }

        console.log('🔵 Aktuell ausgewähltes Treatment:', currentTreatmentId);

        fetch(`/report/ajax/treatments/${patientId}`)
            .then(response => response.json())
            .then(data => {
                console.log('🔵 Treatments erhalten:', data);
                treatmentSelect.innerHTML = '<option value="">-- Bitte Behandlung auswählen --</option>';

                if (data.length === 0) {
                    treatmentSelect.innerHTML = '<option value="">Keine Behandlungen vorhanden</option>';
                    treatmentSelect.disabled = true;
                    console.log('🔴 Keine Treatments - Feld bleibt disabled');
                    return;
                }

                data.forEach(treatment => {
                    const option = document.createElement('option');
                    option.value = treatment.id;
                    option.textContent = treatment.label;

                    if (treatment.id == currentTreatmentId) {
                        option.selected = true;
                        console.log('🟢 Treatment', treatment.id, 'vorausgewählt');
                    }

                    treatmentSelect.appendChild(option);
                });

                treatmentSelect.disabled = false;
                console.log('🟢 Treatment-Select ist jetzt ENABLED!');
            })

            .catch(error => {
                console.error('Fehler beim Laden der Behandlungen:', error);
                alert('Fehler beim Laden der Behandlungen');
            });
    }

    // If a patient is already selected during loading, load this patients data
    if (patientSelect.value){
        loadPatientData(patientSelect.value);
        loadTreatments(patientSelect.value);
    }

    // On patient change
    patientSelect.addEventListener('change', function(){
        if(isSubmitting){
            return;
        }

        const patientId = this.value;

        if (!patientId) {
            if (patientInfo){
                patientInfo.style.display = 'none';
            }
            treatmentSelect.innerHTML = '<option value="">-- Zuerst bitte Patient auswählen --</option>';
            treatmentSelect.disabled = true;
            return;
        }

        loadPatientData(patientId);
        loadTreatments(patientId);
    });


});
