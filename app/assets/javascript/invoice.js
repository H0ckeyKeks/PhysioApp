document.addEventListener('DOMContentLoaded', function() {
    const patientSelect = document.querySelector('#invoice_patient');
    const prescriptionSelect = document.querySelector('#invoice_prescription');
    const totalAmountInput = document.querySelector('#invoice_totalAmount');

    if (!patientSelect || !prescriptionSelect || !totalAmountInput) {
        return;
    }

    // On change of patient
    patientSelect.addEventListener('change', function() {
        const patientId = this.value;

        if (!patientId){
            prescriptionSelect.innerHTML = '<option value="">Optional: Verordnung auswählen...</option>';
            return;
        }

        // AJAX request for prescriptions
        fetch(`/invoice/prescriptions/${patientId}`)
            .then(response=> response.json())
            .then(data => {
                prescriptionSelect.innerHTML = '<option value="">Optional: Verordnung auswählen...</option>';

                data.forEach(prescription => {
                    const option = document.createElement('option');
                    option.value = prescription.id;
                    option.textContent = prescription.label;
                    option.dataset.cost = prescription.cost;
                    prescriptionSelect.appendChild(option);
                });
            });
    });


    // On prescription changed
    prescriptionSelect.addEventListener('change', function(){
        const selectedOption = this.options[this.selectedIndex];
        const cost = selectedOption.dataset.cost;

        if (cost) {
            totalAmountInput.value = parseFloat(cost).toFixed(2);
        }
    });
})
