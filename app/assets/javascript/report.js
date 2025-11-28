document.addEventListener("DOMContentLoaded", function()

{
    const patientSelect = document.querySelector('#report_patient');
    const treatmentSelect = document.querySelector('#report_treatment');
    const patientInfo = document.querySelector('#patient-info');

    if (!patientSelect || !treatmentSelect){
        return;
    }

    // Treatment drop down menu will be deactivated initially
    treatmentSelect.disabled = true;

    // On patient change
    patientSelect.addEventListener('change', function(){
        const patientId = this.value;

        if (!patientId) {
            if (patientInfo){
                patientInfo.style.display = 'none';
            }
            treatmentSelect.innerHTML = '<option value="">-- Zuerst bitte Patient auswählen --</option>';
            treatmentSelect.disabled = true;
            return;
        }

        // AJAX request for patient data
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

        // AJAX request for treatments
        fetch(`/report/ajax/treatments/${patientId}`)
            .then(response => response.json())
            .then(data => {
                treatmentSelect.innerHTML = '<option value="">-- Bitte Behandlung auswählen --</option>';

                if(data.length === 0) {
                    treatmentSelect.innerHTML = '<option value="">Keine Behandlungen vorhanden</option>';
                    treatmentSelect.disabled = true;
                    return;
                }

                data.forEach(treatment => {
                    const option = document.createElement('option');
                    option.value = treatment.id;
                    option.textContent = treatment.label;
                    treatmentSelect.appendChild(option);
                });

                treatmentSelect.disabled = false;
            })

            .catch(error => {
                console.error('Fehler beim Laden der Behandlungen:', error);
                alert('Fehler beim Laden der Behandlungen');
            });
    });
});
