(() => {
    const initializeAgeField = () => {
        const birthDate = document.querySelector('[data-drh-birth-date]');
        const ageField = document.querySelector('[data-drh-age]');
        if (!birthDate || !ageField) {
            return;
        }

        const updateAge = () => {
            const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(birthDate.value);
            if (!match) {
                ageField.value = '';
                return;
            }

            const [, year, month, day] = match.map(Number);
            const date = new Date(year, month - 1, day);
            if (date.getFullYear() !== year || date.getMonth() !== month - 1 || date.getDate() !== day) {
                ageField.value = '';
                return;
            }

            const today = new Date();
            let totalMonths = (today.getFullYear() - year) * 12 + today.getMonth() - (month - 1);
            if (today.getDate() < day) {
                totalMonths -= 1;
            }
            if (totalMonths < 0) {
                ageField.value = '';
                return;
            }

            const years = Math.floor(totalMonths / 12);
            const months = totalMonths % 12;
            ageField.value = `${years} tahun ${months} bulan`;
        };

        birthDate.addEventListener('input', updateAge);
        birthDate.addEventListener('change', updateAge);
        updateAge();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeAgeField);
    } else {
        initializeAgeField();
    }
})();
