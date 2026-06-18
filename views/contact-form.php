<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма зворотного зв’язку</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<main class="page">
    <section class="contact">
        <div class="contact__content">
            <span class="contact__badge">Тестове завдання</span>

            <h1 class="contact__title">Форма зворотного зв’язку</h1>

            <p class="contact__text">
                Заповніть форму. Після успішної перевірки дані будуть відправлені на вказану email-адресу.
            </p>
        </div>

        <div class="contact__card">
            <?php if ($successMessage !== '') : ?>
                <div class="alert alert--success">
                    <?= e($successMessage); ?>
                </div>
            <?php endif; ?>

            <?php if (has_error($errors, 'form')) : ?>
                <div class="alert alert--error">
                    <?= error_message($errors, 'form'); ?>
                </div>
            <?php endif; ?>

            <form class="form" action="" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">

                <div class="form__group">
                    <label class="form__label" for="name">
                        Ім’я
                    </label>

                    <input
                        class="form__control <?= has_error($errors, 'name') ? 'form__control--error' : ''; ?>"
                        type="text"
                        id="name"
                        name="name"
                        value="<?= old_value($old, 'name'); ?>"
                        placeholder="Введіть ваше ім’я"
                        autocomplete="name"
                    >

                    <?php if (has_error($errors, 'name')) : ?>
                        <div class="form__error">
                            <?= error_message($errors, 'name'); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form__group">
                    <label class="form__label" for="email">
                        Email <span>*</span>
                    </label>

                    <input
                        class="form__control <?= has_error($errors, 'email') ? 'form__control--error' : ''; ?>"
                        type="email"
                        id="email"
                        name="email"
                        value="<?= old_value($old, 'email'); ?>"
                        placeholder="example@email.com"
                        autocomplete="email"
                        required
                    >

                    <?php if (has_error($errors, 'email')) : ?>
                        <div class="form__error">
                            <?= error_message($errors, 'email'); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form__group">
                    <label class="form__label" for="message">
                        Повідомлення
                    </label>

                    <textarea
                        class="form__control form__control--textarea <?= has_error($errors, 'message') ? 'form__control--error' : ''; ?>"
                        id="message"
                        name="message"
                        placeholder="Введіть текст повідомлення"
                    ><?= old_value($old, 'message'); ?></textarea>

                    <?php if (has_error($errors, 'message')) : ?>
                        <div class="form__error">
                            <?= error_message($errors, 'message'); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <button class="form__button" type="submit">
                    Відправити форму
                </button>

                <p class="form__note">
                    Поле Email є обов’язковим для заповнення.
                </p>
            </form>
        </div>
    </section>
</main>

</body>
</html>