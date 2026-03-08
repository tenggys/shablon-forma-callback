<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("robots", "noindex, nofollow");
?>
<style>
    body.modal-open {
        overflow: hidden;
    }
    .modal {
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        opacity: 0;
        visibility: hidden;
    }
    .modal.modal-ask-question.show {
        opacity: 1;
        visibility: visible;
    }
    .modal-ask-question.show .modal-ask-question__inner {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .modal .modal-ask-question__order-on-click {
        max-width: 580px;
        padding: 25px 60px;
        box-sizing: border-box;
        overflow-x: hidden;
        position: relative;
    }
    .modal-ask-question.show .modal-ask-question__inner {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .modal-ask-question__inner {
        background: white;
        border-radius: 16px;
        box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
        opacity: 0;
        transform: translateY(-20%) scale(0.8);
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.8s ease;
        max-width: 960px;
        width: 90%;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__name {
        text-align: left;
        font-size: 24px;
        line-height: 24px;
        border-bottom: none;
        padding: 0;
        margin: 0;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__line {
        margin: 15px 0;
        border: 1px solid #f2f2f2;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__content {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        overflow-x: hidden;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__ask-question-order-form {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field {
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field .modal-ask-question__form-label {
        display: block;
        font-size: 16px;
        font-weight: 400;
        font-style: normal;
        line-height: 16px;
        color: #2d2d2d;
        margin-bottom: 8px;
        width: 100%;
        max-width: 100%;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field .form-input.phone-input,
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field .form-input.name-input,
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field .form-input.textarea-input {
        border-radius: 19px;
        padding: 12px 12px;
        display: block;
        width: 100%;
        max-width: 100%;
        border: 1.7px solid #e994c0;
        background-color: #fbfcfd;
        color: #5f5f5f;
        text-align: left;
        appearance: none;
        font-size: 16px;
        line-height: 1.375;
        box-sizing: border-box;
        outline: none;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-field .form-input.textarea-input {
        resize: none;
        height: 130px;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-submit {
        display: flex;
        justify-content: space-between;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-submit .modal-ask-question__submit-button,
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-submit .modal-ask-question__reset-button {
        border-radius: 24px;
        transition: all 0.3s ease-in-out;
        background-color: #ad0068;
        color: #fff;
        padding: 11px 0;
        border: none;
        text-decoration: none;
        text-align: center;
        cursor: pointer;
        appearance: none;
        font-size: 16px;
        line-height: 1.375;
        display: block;
        box-sizing: border-box;
        max-width: 360px;
        width: 48%;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-submit .modal-ask-question__submit-button:hover,
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-submit .modal-ask-question__reset-button:hover {
        background-color: #DD127A;
    }
    .modal .modal-ask-question__order-on-click .modal-ask-question__form-success-message {
        display: none;
    }
    .modal.modal-ask-question .personal-data__label input {
        opacity: 0;
        position: absolute;
        z-index: -1;
    }
    .modal.modal-ask-question .personal-data__label {
        gap: 10px;
        cursor: pointer;
    }
    .modal.modal-ask-question .custom-checkbox {
        max-width: 20px;
        flex-basis: 20px;
        width: 20px;
        height: 20px;
        border: 1px solid rgb(222, 223, 225);
        border-radius: 4px;
        background: rgba(240, 242, 245, 0.3);
        position: relative;
    }
    .modal.modal-ask-question .personal-data__label input:checked + .custom-checkbox:after {
        content: "";
        position: absolute;
        width: 6px;
        height: 6px;
        left: 6px;
        top: 6px;
        background-color: #fff;
        border-radius: 2px;
    }
    .modal.modal-ask-question .personal-data__label-text {
        max-width: calc(100% - 33px);
        width: calc(100% - 33px);
        flex-basis: calc(100% - 33px);
    }
    .modal.modal-ask-question .personal-data__label a, .modal.modal-ask-question .personal-data__label span {
        color: rgb(102, 102, 102, .6);
        font-size: 12px;
    }
    .modal.modal-ask-question .personal-data__label a {
        color: #ad0068;
    }
    .modal.modal-ask-question .personal-data__label input[type=checkbox]:checked + span {
        background-color: #ad0068;
    }
    .modal-ask-question .close-modal {
        cursor: pointer;
        height: 27px;
        outline: none;
        opacity: .5;
        position: absolute;
        -webkit-transition: opacity .2s linear;
        -o-transition: opacity .2s linear;
        transition: opacity .2s linear;
        top: 18px;
        right: 10px;
        width: 40px;
        height: 40px;
    }
    .modal-ask-question .close-modal:after {
        content: "";
        display: block;
        position: absolute;
        top: 50%;
        left: 50%;
        -webkit-transform: translate3d(-50%, -50%, 0);
        transform: translate3d(-50%, -50%, 0);
        background-image: url('/local/templates/ssn-1/resources/417e68d399fa648ce8fa998634bd0348.png');
        background-repeat: no-repeat;
        background-size: cover;
        width: 16px;
        height: 16px;
    }

    @media (max-width: 767.98px) {
        .modal .modal-ask-question__order-on-click {
            max-width: 580px;
            padding: 16px 20px;
            box-sizing: border-box;
            overflow-x: hidden;
            position: relative;
        }
    }
    .ask-question {
        border: none;
        left: -101px;
        z-index: 100;
        background-color: #ad0068;
        position: fixed;
        padding: 8px 50px;
        transform: rotate(270deg);
        top: calc(80% - 100px);
        font-size: 19px;
        cursor: pointer;
        font-weight: 600;
        color: #fff;
        transition: 0.3s ease;
    }
    .ask-question:hover {
        background-color: #DD127A;
    }
</style>
<button class="ask-question">
    Задать вопрос
</button>
<div class="modal modal-ask-question modal-buy-ask-question">
    <div class="modal-stock__inner modal-ask-question__inner modal-ask-question__order-on-click">
        <div class="modal-ask-question__wrapper">
            <p class="modal-ask-question__name">Задать вопрос</p>
            <div class="modal-ask-question__line"></div>
            <div class="modal-ask-question__content flex-row">
                <form class="modal-ask-question__ask-question-order-form" action="<?= htmlspecialchars($APPLICATION->GetCurDir()) ?>" method="POST">
                    <div class="modal-ask-question__form-field">
                        <label for="ask-question-name" class="modal-ask-question__form-label">Ваше имя</label>
                        <input type="text" id="ask-question-name" name="name" class="form-input name-input">
                    </div>
                    <div class="modal-ask-question__form-field">
                        <label for="ask-question-email" class="modal-ask-question__form-label">Почта *</label>
                        <input type="email" id="ask-question-email" name="email" class="form-input name-input" placeholder="Email" required>
                    </div>
                    <div class="modal-ask-question__form-field">
                        <label for="ask-question-phone" class="modal-ask-question__form-label">Телефон</label>
                        <input type="tel" id="ask-question-phone" name="phone" class="form-input phone-input" placeholder="+7 (___) ___-__-__" data-mask="+7 (000) 000-00-00">
                    </div>
                    <div class="modal-ask-question__form-field">
                        <label for="ask-question-textarea" class="modal-ask-question__form-label">Вопрос</label>
                        <textarea name="comment" id="ask-question-textarea" class="form-input textarea-input" placeholder="Ваш вопрос..." maxlength="500"></textarea>
                    </div>
                    <label class="personal-data__label flex-row flex-align-items-center" for="modal-form-1-ask-question">
                        <input id="modal-form-1-ask-question" type="checkbox" name="licenses_popup" value="Y" required>
                        <span class="custom-checkbox"></span>
                        <span class="personal-data__label-text">
                            Нажимая кнопку "Перезвонить мне", я соглашаюсь на обработку моих персональных данных на условиях и для целей, определенных <a href="/politika-v-otnoshenii-obrabotki-personalnykh-dannykh/" target="_blank">Политикой конфиденциальности</a>.*
                        </span>
                    </label>
                    <input type="hidden" name="form_type" value="ask-question">
                    <input type="hidden" name="form_name" value="Задать вопрос">
                    <input type="hidden" name="page_url" value="<?= htmlspecialchars(($_SERVER['HTTPS'] ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $APPLICATION->GetCurDir()) ?>">
                    <div class="modal-ask-question__form-submit">
                        <button type="submit" class="modal-ask-question__submit-button">Отправить запрос</button>
                        <button class="modal-ask-question__reset-button">Сбросить</button>
                    </div>
                    <div class="modal-ask-question__form-error-message" style="display: none;">
                        <p>Произошла ошибка при отправке формы. Пожалуйста, попробуйте еще раз.</p>
                    </div>
                </form>
                <div class="modal-ask-question__form-success-message">
                    <p>Ваш вопрос успешно отправлен! Мы свяжемся с вами в ближайшее время.</p>
                </div>
            </div>
        </div>
        <span class="close-modal"></span>
    </div>
</div>

<script>
    //Модальное окно "Задать вопрос"
    document.addEventListener('DOMContentLoaded', function() {
        const askQuestionBtn = document.querySelector('.ask-question');
        const modal = document.querySelector('.modal-ask-question');
        
        // Открытие модального окна
        if (askQuestionBtn) {
            askQuestionBtn.addEventListener('click', function(e) {
                e.preventDefault();
                if (modal) {
                    document.body.classList.add('modal-open');
                    modal.classList.add('show');
                }
            });
        }
        // Закрытие модального окна
        if (modal) {
            // Закрытие по крестику
            const closeBtn = modal.querySelector('.close-modal');
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    document.body.classList.remove('modal-open');
                    modal.classList.remove('show');
                });
            }
            // Сброс формы при клике на кнопку "Сбросить"
            const resetBtn = modal.querySelector('.modal-ask-question__reset-button');
            if (resetBtn) {
                resetBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = modal.querySelector('.modal-ask-question__ask-question-order-form');
                    if (form) {
                        form.reset();
                    }
                });
            }
            // Закрытие по клику на затемненную область
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.classList.remove('modal-open');
                    modal.classList.remove('show');
                }
            });
        }
        // Маска для телефона
        if (typeof $ !== 'undefined' && $.fn.mask) {
            $('#ask-question-phone').mask('+7 (000) 000-00-00', {
                placeholder: '+7 (___) ___-__-__',
                clearIfNotMatch: true
            });
        }
        // Отправка формы заказа звонка
        const askQuestionForm = document.querySelector('.modal-ask-question__ask-question-order-form');
        if (askQuestionForm) {
            askQuestionForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const submitBtn = this.querySelector('.modal-ask-question__submit-button');
                const originalText = submitBtn ? submitBtn.textContent : 'Перезвоните мне';
                // Блокируем кнопку во время отправки
                if (submitBtn) {
                    submitBtn.textContent = 'Отправляем...';
                    submitBtn.disabled = true;
                }
                // Скрываем предыдущие сообщения
                const successMessage = modal.querySelector('.modal-ask-question__form-success-message');
                const errorMessage = modal.querySelector('.modal-ask-question__form-error-message');
                
                if (successMessage) successMessage.style.display = 'none';
                if (errorMessage) errorMessage.style.display = 'none';
                
                // Отправляем данные
                fetch('/lk/form/formTest.php', {
                    method: 'POST',
                    body: new FormData(this)
                })
                .then(response => response.text())
                .then(data => {
                    console.log(data);
                    
                    if (data.includes('успешно')) {
                        // Скрываем форму и показываем успешное сообщение
                        askQuestionForm.style.display = 'none';
                        if (successMessage) successMessage.style.display = 'block';
                        if (errorMessage) errorMessage.style.display = 'none';
                        
                        // Сбрасываем форму
                        askQuestionForm.reset();
                    } else {
                        // Показываем сообщение об ошибке
                        if (successMessage) successMessage.style.display = 'none';
                        if (errorMessage) {
                            errorMessage.style.display = 'block';
                        }
                    }
                })
                .catch(error => {
                    console.error('Ошибка отправки формы:', error);
                    const errorMessage = modal.querySelector('.modal-ask-question__form-error-message');
                    if (errorMessage) {
                        errorMessage.style.display = 'block';
                    }
                })
                .finally(() => {
                    if (submitBtn) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                });
            });
        }
    });
</script>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>