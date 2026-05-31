function showForm(formId) {
    const forms = document.querySelectorAll('.form-box');
    forms.forEach(form => {
        form.style.opacity = '0';
        setTimeout(() => {
            form.classList.remove('active');
        }, 200);
    });

    setTimeout(() => {
        const targetForm = document.getElementById(formId);
        targetForm.classList.add('active');
        targetForm.style.opacity = '1';
    }, 250);
}