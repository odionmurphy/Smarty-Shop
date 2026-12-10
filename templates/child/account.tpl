{extends file='layout.tpl'}

{block name='title'}{$pageTitle|escape}{/block}

{block name='header'}
    <header class="account-header page-shell">
        <a class="logo" href="/" aria-label="ShopLaser Startseite"><span class="logo-mark">s.</span><span>{$shopName|escape}<small>Mode · Schuhe · Accessoires</small></span></a>
        <a class="text-link" href="/">Weiter einkaufen <span aria-hidden="true">→</span></a>
    </header>
{/block}

{block name='content'}
    <section class="account-page page-shell">
        <div class="account-card">
            {if $currentUserName}
                <h1>Dein Konto</h1>
                <p class="account-intro">Angemeldet als {$currentUserName|escape}.</p>
                <a class="button button-dark account-primary-action" href="/checkout.php">Zum Checkout <span aria-hidden="true">→</span></a>
                <form method="post" action="/account.php" class="account-logout-form">
                    <input type="hidden" name="csrf_token" value="{$csrfToken|escape}">
                    <input type="hidden" name="intent" value="logout">
                    <button class="text-link" type="submit">Abmelden</button>
                </form>
            {else}
                <h1>{if $accountMode === 'register'}Konto erstellen{else}Willkommen zurück{/if}</h1>
                <p class="account-intro">{if $accountMode === 'register'}Erstelle ein Konto für deinen Checkout.{else}Melde dich an, um zum Checkout zu gehen.{/if}</p>

                {if $successMessage}<p class="form-notice form-notice-success" role="status">{$successMessage|escape}</p>{/if}
                {if $formError}<p class="form-notice form-notice-error" role="alert">{$formError|escape}</p>{/if}

                <form method="post" action="/account.php" class="account-form">
                    <input type="hidden" name="csrf_token" value="{$csrfToken|escape}">
                    <input type="hidden" name="intent" value="{$accountMode|escape}">
                    <input type="hidden" name="next" value="{$nextPage|escape}">

                    {if $accountMode === 'register'}
                        <div class="account-field">
                            <label for="account-name">Name</label>
                            <input id="account-name" name="name" type="text" autocomplete="name" maxlength="120" value="{$nameValue|escape}" required>
                        </div>
                    {/if}
                    <div class="account-field">
                        <label for="account-email">E-Mail-Adresse</label>
                        <input id="account-email" name="email" type="email" autocomplete="email" maxlength="254" value="{$emailValue|escape}" required{if $emailError} aria-invalid="true" aria-describedby="email-error"{/if}>
                        {if $emailError}<small class="field-error" id="email-error">{$emailError|escape}</small>{/if}
                    </div>
                    <div class="account-field">
                        <label for="account-password">Passwort</label>
                        <div class="password-control">
                            <input id="account-password" name="password" type="password" autocomplete="{if $accountMode === 'register'}new-password{else}current-password{/if}" {if $accountMode === 'register'}minlength="12" maxlength="72" data-uppercase-password aria-describedby="password-help{if $passwordError} password-error{/if}"{/if} required>
                            <button class="password-visibility" type="button" data-toggle-password aria-controls="account-password" aria-pressed="false">Anzeigen</button>
                        </div>
                        {if $accountMode === 'register'}
                            <small id="password-help">Mindestens 12 Zeichen und ein Großbuchstabe; höchstens 72 Bytes.</small>
                            {if $passwordError}<small class="field-error" id="password-error">{$passwordError|escape}</small>{/if}
                        {/if}
                    </div>
                    {if $accountMode === 'register'}
                        <div class="account-field">
                            <label for="account-password-confirmation">Passwort wiederholen</label>
                            <div class="password-control">
                                <input id="account-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" maxlength="72" required>
                                <button class="password-visibility" type="button" data-toggle-password aria-controls="account-password-confirmation" aria-pressed="false">Anzeigen</button>
                            </div>
                        </div>
                    {/if}
                    <button class="button button-dark account-primary-action" type="submit">{if $accountMode === 'register'}Konto erstellen{else}Anmelden{/if}<span aria-hidden="true">→</span></button>
                </form>

                <p class="account-switch">{if $accountMode === 'register'}Schon registriert? <a href="/account.php?mode=login&next={$nextPage|escape}">Jetzt anmelden</a>{else}Noch kein Konto? <a href="/account.php?mode=register&next={$nextPage|escape}">Konto erstellen</a>{/if}</p>
                <p class="account-data-note">Gespeichert wird ein Passwort-Hash, kein lesbares Passwort. Den Speicherort findest du in der README. Zahlungen laufen über Stripe im Testmodus.</p>
            {/if}
        </div>
    </section>
{/block}

{block name='footer'}
    <footer class="account-footer page-shell"><span>© {$currentYear} {$shopName|escape}</span><a href="/">Zum Sortiment</a></footer>
{/block}

{block name='scripts'}<script src="/account.js" defer></script>{/block}
