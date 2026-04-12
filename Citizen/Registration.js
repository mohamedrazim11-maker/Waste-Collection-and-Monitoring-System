const registrationForm = document.querySelector('form');

if (registrationForm) {
    const nicInput = registrationForm.querySelector('[name="nicNUM"]');
    const districtInput = registrationForm.querySelector('[name="district"]');
    const usernameInput = registrationForm.querySelector('[name="username"]');
    const passwordInput = registrationForm.querySelector('[name="password"]');

    const nicPattern = /^(\d{9}[Vv]|\d{12})$/;

    function validateNic() {
        const nic = nicInput.value.trim();

        if (nic === '') {
            nicInput.setCustomValidity('NIC is required.');
            return false;
        }

        if (!nicPattern.test(nic)) {
            nicInput.setCustomValidity('Invalid NIC format. Use 952345678V or 199523456789.');
            return false;
        }

        nicInput.setCustomValidity('');
        return true;
    }

    nicInput.addEventListener('input', () => {
        // Normalize trailing letter to uppercase for old NIC format.
        nicInput.value = nicInput.value.trim().toUpperCase();
        validateNic();
    });

    registrationForm.addEventListener('submit', function (e) {
        const nicValid = validateNic();
        const district = districtInput.value.trim();
        const username = usernameInput.value.trim();
        const password = passwordInput.value;

        districtInput.setCustomValidity(district === '' ? 'Select a district.' : '');
        usernameInput.setCustomValidity(username === '' ? 'Username is required.' : '');
        passwordInput.setCustomValidity(password.length < 6 ? 'Password must be at least 6 characters.' : '');

        if (!nicValid || district === '' || username === '' || password.length < 6) {
            e.preventDefault();
            registrationForm.reportValidity();
        }
    });
}
