document.addEventListener('DOMContentLoaded', function () {
    emailjs.init("ZwjuY73-ynL-n0RXI"); // Инициализация после загрузки DOM

    const form = document.querySelector('.cta-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Предотвращаем стандартную отправку формы

            emailjs.sendForm('service_7wzr0aa', 'template_yzh4j8p', this)
                .then(function (response) {
                    alert('Форма успешно отправлена!');
                    console.log('SUCCESS!', response.status, response.text);
                }, function (error) {
                    alert('Ошибка отправки. Попробуйте снова.');
                    console.log('FAILED...', error);
                });
        });
    }
});

