<?php

return [

    'graphql' => [
        'headers' => [
            'unknown-channel' => 'Canalul „:code” din antetul X-Channel nu există.',
            'storefront-key-required' => 'Antetul X-STOREFRONT-KEY este obligatoriu',
            'storefront-key-invalid' => 'Cheie storefront invalidă',
            'storefront-key-rate-limited' => 'Limita de cereri a fost depășită. Vă rugăm să încercați din nou după :seconds secunde',
            'api-key-header-required' => 'Antetul :header este obligatoriu',
            'api-key-header-required-for-operation' => 'Antetul :header este obligatoriu pentru această operațiune',
            'api-key-invalid-or-inactive' => 'Cheie API :type invalidă sau inactivă',
            'api-key-ip-not-allowed' => 'Adresa IP nu este permisă pentru această cheie',
            'api-key-invalid' => 'Cheie API invalidă',
            'api-key-unverifiable' => 'Cheia API nu a putut fi verificată. Încercați din nou.',
            'api-key-rate-limit-exceeded' => 'Limita de cereri a fost depășită',
        ],

        'cart' => [
            'authentication-required' => 'Tokenul de autentificare este obligatoriu',
            'invalid-token' => 'Token de autentificare invalid sau expirat',
            'unauthorized-access' => 'Acces neautorizat la coș',
            'merge-requires-auth' => 'Îmbinarea coșului de vizitator necesită autentificare',
            'unknown-operation' => 'Operațiune necunoscută asupra coșului',

            'cart-not-found' => 'Coșul nu a fost găsit',
            'guest-cart-not-found' => 'Coșul de vizitator nu a fost găsit',
            'product-not-found' => 'Produsul nu a fost găsit',

            'product-id-quantity-required' => 'ID-ul produsului și cantitatea sunt obligatorii',
            'cart-item-id-quantity-required' => 'ID-ul articolului din coș și cantitatea sunt obligatorii',

            'file-token-invalid' => 'Referința fișierului încărcat este invalidă sau a expirat. Încărcați din nou fișierul.',
            'file-token-forbidden' => 'Acest fișier încărcat nu aparține coșului dumneavoastră.',
            'customizable-option-required' => 'Opțiunea personalizabilă „:label” este obligatorie.',
            'customizable-file-option-invalid' => 'Opțiunea selectată nu este o opțiune de tip fișier pentru acest produs.',
            'customizable-file-invalid' => 'Fișierul lipsește, are o extensie neacceptată sau este prea mare.',
            'cart-item-id-required' => 'ID-ul articolului din coș este obligatoriu',
            'item-ids-required' => 'Lista de ID-uri ale articolelor este obligatorie',

            'event-booking-quantity-not-changeable' => 'Cantitatea produsului de rezervare pentru eveniment nu poate fi modificată. Cantitatea este determinată de biletele selectate.',
            'appointment-booking-quantity-not-changeable' => 'Cantitatea produsului de rezervare pentru programare nu poate fi modificată.',
            'coupon-code-required' => 'Codul cuponului este obligatoriu',
            'address-data-required' => 'Țara, județul și codul poștal sunt obligatorii',
            'grouped-qty-required' => 'Produsul grupat necesită cantitățile selectate. Transmiteți groupedQty ca șir JSON, de ex. {"101":2,"102":1}.',
            'grouped-qty-must-include-all' => 'Produsul grupat necesită cantități pentru toate produsele asociate. ID-uri lipsă: :ids.',
            'grouped-qty-invalid-associated' => 'Cantitățile produsului grupat conțin ID-uri de produse asociate invalide: :ids.',
            'grouped-qty-invalid-quantity' => 'Cantitate invalidă pentru produsul asociat cu ID-ul :id. Cantitatea trebuie să fie un număr întreg nenegativ.',
            'bundle-qty-not-changeable' => 'Cantitatea pentru opțiunea pachetului „:option” nu poate fi modificată. Cantitatea permisă este :qty.',

            'add-product-failed' => 'Adăugarea produsului în coș a eșuat',
            'update-item-failed' => 'Actualizarea articolului din coș a eșuat',
            'remove-item-failed' => 'Eliminarea articolului din coș a eșuat',
            'remove-coupon-failed' => 'Eliminarea cuponului a eșuat',
            'coupon-applied' => 'Cuponul a fost aplicat cu succes',
            'coupon-removed' => 'Cuponul a fost eliminat cu succes',
            'move-to-wishlist-failed' => 'Mutarea articolului în lista de dorințe a eșuat',
            'estimate-shipping-failed' => 'Estimarea costului de livrare a eșuat',

            'product-added-successfully' => 'Produsul a fost adăugat în coș cu succes',
            'cart-item-updated-successfully' => 'Articolul din coș a fost actualizat cu succes',
            'guest-cart-merged' => 'Coșul de vizitator a fost îmbinat cu succes',
            'using-authenticated-cart' => 'Se folosește coșul clientului autentificat',
            'cart-item-not-found' => 'Articolul din coș nu a fost găsit',
            'new-guest-cart-created' => 'A fost creat un nou coș de vizitator cu un token de sesiune unic',
            'select-items-to-remove' => 'Vă rugăm să selectați articolele de eliminat',
            'select-items-to-move-wishlist' => 'Vă rugăm să selectați articolele de mutat în lista de dorințe',
            'invalid-or-expired-token' => 'Tokenul coșului este invalid sau a expirat. Vă rugăm să creați un coș nou.',
            'invalid-token-of-login-user' => 'Tokenul utilizatorului autentificat este invalid.',
            'booking-note-required' => 'booking.note este obligatoriu pentru rezervarea de mese.',
            'booking-date-required' => 'booking.date este obligatoriu atunci când booking.slot este un interval orar formatat.',
            'booking-qty-required' => 'booking.qty este obligatoriu pentru rezervarea la eveniment.',
            'booking-ticket-qty-invalid' => 'Cantitatea de bilete pentru eveniment trebuie să fie un număr nenegativ.',
            'booking-ticket-required' => 'Selectați cantitatea pentru cel puțin un bilet pentru rezervarea la eveniment.',
            'booking-slot-unavailable' => 'Intervalul selectat nu este disponibil pentru data specificată.',
            'invalid-quantity' => 'Cantitatea trebuie să fie de cel puțin 1',
            'product-id-required' => 'ID-ul produsului este obligatoriu',
            'shipping-address-required' => 'Țara și codul poștal sunt obligatorii pentru estimarea livrării',
        ],

        'token-verification' => [
            'invalid-operation' => 'Operațiune invalidă',
            'invalid-input-data' => 'Date de intrare invalide',
            'token-required' => 'Tokenul este obligatoriu',
            'invalid-token-format' => 'Format de token invalid',
            'token-not-found-or-expired' => 'Tokenul nu a fost găsit sau a expirat',
            'customer-not-found' => 'Clientul nu a fost găsit',
            'customer-account-suspended' => 'Contul clientului este suspendat',
            'error-verifying-token' => 'Eroare la verificarea tokenului',
            'token-is-valid' => 'Tokenul este valid',
            'unauthenticated' => 'Neautentificat. Vă rugăm să vă autentificați pentru a efectua această acțiune',
        ],

        'forgot-password' => [
            'invalid-operation' => 'Operațiune invalidă',
            'invalid-input-data' => 'Date de intrare invalide',
            'email-required' => 'Adresa de e-mail este obligatorie',
            'reset-link-sent' => 'Linkul de resetare a fost trimis cu succes pe adresa dumneavoastră de e-mail',
        ],

        'reset-password' => [
            'failed' => 'Parola nu a putut fi resetată. Vă rugăm să încercați din nou.',
        ],

        'rate-limit' => [
            'too-many-attempts' => 'Prea multe încercări. Vă rugăm să încercați din nou peste :seconds secunde.',
        ],

        'logout' => [
            'invalid-operation' => 'Operațiune invalidă',
            'invalid-input-data' => 'Date de intrare invalide',
            'token-required' => 'Tokenul este obligatoriu',
            'invalid-token-format' => 'Format de token invalid',
            'logged-out-successfully' => 'V-ați deconectat cu succes',
            'token-not-found-or-expired' => 'Tokenul nu a fost găsit sau a expirat deja',
            'error-during-logout' => 'Eroare la deconectare',
            'unauthenticated' => 'Neautentificat. Vă rugăm să vă autentificați pentru a efectua această acțiune',
        ],

        'address' => [
            'deleted-successfully' => 'Adresa a fost ștearsă cu succes',
            'authentication-required' => 'Tokenul de autentificare este obligatoriu',
            'invalid-token' => 'Token invalid sau expirat',
            'unknown-operation' => 'Operațiune necunoscută',
            'address-id-required' => 'ID-ul adresei este obligatoriu',
            'address-not-found' => 'Adresa nu a fost găsită sau nu aparține acestui client',
            'retrieved' => 'Adresele au fost preluate cu succes',
            'fetch-failed' => 'Preluarea adreselor a eșuat:',
            'field-required' => 'Câmpul :field este obligatoriu',
        ],

        'customer-profile' => [
            'authentication-required' => 'Tokenul de autentificare este obligatoriu. Vă rugăm să furnizați tokenul în datele de intrare ale interogării',
            'invalid-token' => 'Token invalid sau expirat',
            'profile-updated' => 'Profilul clientului a fost actualizat cu succes',
        ],

        'customer' => [
            'password-mismatch' => 'Parola și confirmarea parolei nu se potrivesc',
            'confirm-password-required' => 'Confirmarea parolei este obligatorie la schimbarea parolei',
            'current-password-required' => 'Parola actuală este necesară pentru a vă schimba parola',
            'current-password-incorrect' => 'Parola actuală introdusă este incorectă',
            'verify-email-to-login' => 'Contul dumneavoastră a fost creat. Vă rugăm să vă verificați adresa de e-mail pentru a vă autentifica.',
            'delete-password-required' => 'Parola este necesară pentru a vă șterge contul',
            'delete-password-incorrect' => 'Parola introdusă este incorectă',
            'delete-has-active-orders' => 'Contul nu poate fi șters cât timp aveți comenzi în așteptare sau în procesare',
            'delete-success' => 'Contul tău a fost șters cu succes.',
            'unauthenticated' => 'Neautentificat. Vă rugăm să vă autentificați pentru a efectua această acțiune',
            'id-required' => 'ID-ul clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/admin/customers/1" sau un ID numeric',
            'not-found' => 'Clientul nu a fost găsit',
            'phone-special-chars-not-allowed' => 'Numărul de telefon mobil poate conține doar cifre. Caracterele speciale nu sunt permise',
            'email-already-taken' => 'Această adresă de e-mail este deja înregistrată pentru alt cont',
            'invalid-gender' => 'Valoare invalidă pentru gen „:gender”. Valorile permise sunt: :valid',
        ],

        'product-review' => [
            'id-required' => 'ID-ul recenziei produsului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/reviews/1" sau un ID numeric',
            'not-found' => 'Recenzia produsului cu ID-ul „:id” nu a fost găsită',
            'item-not-found' => 'Elementul „:id” nu a fost găsit.',
            'product-id-required' => 'ID-ul produsului este obligatoriu',
            'product-not-found' => 'Produsul nu a fost găsit',
            'rating-invalid' => 'Evaluarea trebuie să fie între 1 și 5',
            'title-required' => 'Titlul recenziei este obligatoriu',
            'comment-required' => 'Comentariul recenziei este obligatoriu',
            'review-disabled' => 'Recenziile produselor sunt dezactivate momentan',
            'guest-review-disabled' => 'Recenziile vizitatorilor nu sunt permise. Vă rugăm să vă autentificați pentru a trimite o recenzie',
            'owner-required' => 'Vă rugăm să vă autentificați pentru a vă gestiona recenzia',
            'not-owned' => 'Această recenzie nu a fost scrisă de dumneavoastră și nu poate fi modificată sau ștearsă',
            'invalid-attachments' => 'Format invalid al atașamentelor.',
            'invalid-product-id-format' => 'Format de ID de produs invalid. Se așteaptă un format IRI precum "/api/shop/products/1" sau un ID numeric',
        ],

        'customer-review' => [
            'id-required' => 'ID-ul recenziei clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-reviews/1" sau un ID numeric',
            'not-found' => 'Recenzia clientului cu ID-ul „:id” nu a fost găsită',
        ],

        'newsletter' => [
            'error-during-subscription' => 'Abonarea nu poate fi finalizată în acest moment. Vă rugăm să încercați din nou mai târziu',
        ],

        'contact-us' => [
            'success' => 'Solicitarea dumneavoastră a fost trimisă cu succes. Vă vom răspunde în curând',
            'failed' => 'Solicitarea dumneavoastră nu poate fi trimisă în acest moment. Vă rugăm să încercați din nou mai târziu',
            'invalid-input' => 'Date invalide în formularul de contact',
        ],

        'customer-order' => [
            'id-required' => 'ID-ul comenzii clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-orders/1" sau un ID numeric',
            'not-found' => 'Comanda clientului cu ID-ul „:id” nu a fost găsită',
        ],

        'return' => [
            'not-found' => 'Cererea de retur nu a fost găsită.',
            'disabled' => 'Retururile nu sunt activate pentru acest magazin.',
            'invalid-input' => 'Detaliile returului lipsesc sau sunt invalide.',
            'invalid-resolution-type' => 'Tipul de soluționare trebuie să fie "return" sau "cancel_items".',
            'agreement-required' => 'Trebuie să acceptați politica de retur.',
            'invalid-order' => 'Comanda selectată nu este validă.',
            'invalid-item' => 'Articolul selectat nu este eligibil pentru retur.',
            'qty-exceeds' => 'Cantitatea solicitată depășește cantitatea returnabilă.',
            'invalid-package-condition' => 'Starea pachetului trebuie să fie "open" sau "packed".',
            'invalid-image' => 'Unul sau mai multe dintre fișierele încărcate au un tip de fișier neacceptat.',
            'invalid-custom-field' => 'Câmp personalizat necunoscut „:id”.',
            'custom-field-required' => 'Câmpul „:field” este obligatoriu.',
            'invalid-custom-field-value' => 'Valoarea pentru „:field” nu se numără printre opțiunile permise.',
            'created' => 'Cererea de retur a fost creată cu succes.',
            'canceled' => 'Cererea de retur a fost anulată cu succes.',
            'already-canceled' => 'Cererea de retur este deja anulată.',
            'cancel-not-allowed' => 'Această cerere de retur nu poate fi anulată.',
            'close-not-allowed' => 'Această cerere de retur nu poate fi închisă.',
            'reopened' => 'Cererea de retur a fost redeschisă cu succes.',
            'reopen-not-allowed' => 'Această cerere de retur nu poate fi redeschisă.',
            'closed' => 'Cererea de retur a fost închisă cu succes.',
            'message-sent' => 'Mesajul a fost trimis cu succes.',
            'attachment-not-found' => 'Atașamentul mesajului nu a fost găsit.',
        ],

        'eu-withdrawal' => [
            'not-found' => 'Declarația de retragere nu a fost găsită.',
            'order-not-found' => 'Comanda nu a fost găsită sau nu este eligibilă pentru retragere.',
            'too-many-attempts' => 'Prea multe încercări. Vă rugăm să încercați din nou peste :seconds secunde.',
            'created' => 'Declarația de retragere a fost depusă cu succes.',
        ],

        'customer-order-shipment' => [
            'id-required' => 'ID-ul expedierii este obligatoriu',
            'not-found' => 'Expedierea cu ID-ul „:id” nu a fost găsită sau nu aparține acestui client',
            'item-not-found' => 'Articolul expedierii cu ID-ul „:id” nu a fost găsit sau nu aparține acestui client',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-order-shipments/1" sau un ID numeric',
        ],

        'cancel-order' => [
            'order-id-required' => 'ID-ul comenzii este obligatoriu pentru anularea unei comenzi',
            'not-found' => 'Comanda cu ID-ul „:id” nu a fost găsită sau nu aparține acestui client',
            'cancel-success' => 'Comanda a fost anulată cu succes',
            'cancel-failed' => 'Comanda nu poate fi anulată. Este posibil să fi fost deja procesată, expediată sau anulată',
        ],

        'reorder' => [
            'order-id-required' => 'ID-ul comenzii este obligatoriu pentru a comanda din nou',
            'not-found' => 'Comanda cu ID-ul „:id” nu a fost găsită sau nu aparține acestui client',
            'reorder-success' => ':count articol(e) din comanda anterioară au fost adăugate în coș',
            'no-items-added' => 'Niciun articol nu a putut fi adăugat în coș. Produsele pot fi epuizate sau indisponibile',
        ],

        'customer-downloadable-product' => [
            'id-required' => 'ID-ul produsului descărcabil al clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-downloadable-products/1" sau un ID numeric',
            'not-found' => 'Produsul descărcabil al clientului cu ID-ul „:id” nu a fost găsit',

            'download' => [
                'unauthenticated' => 'Neautorizat: este necesară autentificarea clientului.',
                'not-found' => 'Produsul descărcabil nu a fost găsit.',
                'pending' => 'Descărcarea este în așteptare. Vă rugăm să așteptați facturarea comenzii.',
                'limit-exceeded' => 'Limita de descărcări a fost depășită.',
                'no-downloads-remaining' => 'Nu mai sunt descărcări disponibile.',
                'file-not-found' => 'Fișierul nu a fost găsit.',
                'link-not-found' => 'Linkul descărcabil nu a fost găsit.',
            ],
        ],

        'customer-invoice' => [
            'id-required' => 'ID-ul facturii clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-invoices/1" sau un ID numeric',
            'not-found' => 'Factura clientului cu ID-ul „:id” nu a fost găsită',
        ],

        'auth' => [
            'no-token-provided' => 'Nu a fost furnizat niciun token de autentificare. Vă rugăm să furnizați tokenul în antetul Authorization ca "Bearer <token>" sau în câmpul input.token',
            'invalid-or-expired-token' => 'Token invalid sau expirat',
            'request-not-found' => 'Cererea nu a fost găsită în context',
            'token-required' => 'Tokenul de autentificare este obligatoriu. Vă rugăm să furnizați tokenul în antetul Authorization ca "Bearer <token>"',
            'unknown-resource' => 'Resursă necunoscută',
            'cannot-update-other-profile' => 'Neautorizat: nu puteți actualiza profilul altui client',
            'resource-forbidden' => 'Nu aveți autorizația de a accesa această resursă.',
            'refresh-token-invalid' => 'Tokenul de reîmprospătare este invalid sau a expirat. Autentifică-te din nou.',
            'too-many-login-attempts' => 'Prea multe încercări de autentificare. Încercați din nou peste :seconds secunde.',
            'too-many-refresh-requests' => 'Prea multe reîmprospătări de token. Încercați din nou peste :seconds secunde.',
            'rate-limit-exceeded' => 'Prea multe încercări.',
            'access-token-expired' => 'Tokenul de acces a expirat. Reîmprospătează-l pentru a continua.',
            'logged-out-all' => 'Ați fost deconectat din toate sesiunile.',
            'session-not-found' => 'Sesiunea nu a fost găsită.',
            'session-revoked' => 'Sesiunea a fost revocată.',
        ],

        'upload' => [
            'invalid-base64' => 'Date de imagine codificate base64 invalide',
            'size-exceeds-limit' => 'Dimensiunea imaginii nu trebuie să depășească 5MB',
            'invalid-format' => 'Format de imagine invalid. Vă rugăm să furnizați o imagine codificată base64 cu schema data URI (data:image/jpeg;base64,...)',
            'failed' => 'Încărcarea imaginii a eșuat',
        ],

        'attribute' => [
            'code-already-exists' => 'Codul atributului există deja',
            'option-id-required' => 'Parametrul "attributeId" este obligatoriu la interogarea directă a opțiunilor de atribut',
            'id-required' => 'ID-ul atributului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/attributes/1" sau un ID numeric',
            'not-found' => 'Atributul nu a fost găsit',
        ],

        'attribute-option' => [
            'id-required' => 'ID-ul opțiunii de atribut este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/attribute-options/1" sau un ID numeric',
            'not-found' => 'Opțiunea de atribut nu a fost găsită',
        ],

        'channel' => [
            'id-required' => 'ID-ul canalului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/channels/1" sau un ID numeric',
            'not-found' => 'Canalul nu a fost găsit',
        ],

        'country-state' => [
            'id-required' => 'ID-ul județului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/country-states/1" sau un ID numeric',
            'not-found' => 'Județul nu a fost găsit',
            'country-id-required' => 'ID-ul țării este obligatoriu',
        ],

        'country' => [
            'id-required' => 'ID-ul țării este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/countries/1" sau un ID numeric',
            'not-found' => 'Țara nu a fost găsită',
        ],

        'login' => [
            'invalid-credentials' => 'E-mail sau parolă invalidă',
            'account-suspended' => 'Contul dumneavoastră a fost suspendat',
            'account-inactive' => 'Contul dumneavoastră nu este activat. Vă rugăm să contactați asistența.',
            'email-not-verified' => 'Vă rugăm să vă verificați adresa de e-mail înainte de autentificare.',
            'successful' => 'V-ați autentificat cu succes',
            'invalid-request' => 'Cerere de autentificare invalidă',
        ],

        'social-login' => [
            'signed-in' => 'V-ați autentificat cu succes.',
            'token-required' => 'Este necesar un token de autentificare socială.',
            'invalid-token' => 'Tokenul de autentificare socială este invalid sau a expirat. Vă rugăm să încercați din nou.',
            'google-not-configured' => 'Autentificarea cu Google nu este configurată pentru acest magazin.',
            'wrong-audience' => 'Acest token a fost emis pentru o altă aplicație.',
            'email-required' => 'Furnizorul nu a partajat o adresă de e-mail. Vă rugăm să vă înregistrați cu adresa de e-mail.',
            'account-inactive' => 'Contul dumneavoastră nu este activat. Vă rugăm să contactați asistența.',
            'provider-not-supported' => 'Acest furnizor de autentificare socială nu este acceptat.',
            'provider-disabled' => 'Acest furnizor de autentificare socială nu este activat.',
        ],

        'checkout' => [
            'invalid-input' => 'Date de intrare invalide pentru operațiunea de finalizare a comenzii',
            'billing-address-required' => 'Adresa de facturare este obligatorie',
            'shipping-address-required' => 'Adresa de livrare este obligatorie pentru expedieri',
            'address-save-failed' => 'Salvarea adresei a eșuat',
            'address-saved' => 'Adresa a fost salvată cu succes',
            'shipping-method-required' => 'Metoda de livrare este obligatorie',
            'invalid-shipping-method' => 'Metodă de livrare invalidă sau indisponibilă',
            'shipping-method-save-failed' => 'Salvarea metodei de livrare a eșuat',
            'shipping-method-saved' => 'Metoda de livrare a fost salvată cu succes',
            'shipping-method-error' => 'Eroare la salvarea metodei de livrare',
            'payment-method-required' => 'Metoda de plată este obligatorie',
            'invalid-payment-method' => 'Metodă de plată invalidă sau indisponibilă',
            'payment-method-save-failed' => 'Salvarea metodei de plată a eșuat',
            'payment-method-saved' => 'Metoda de plată a fost salvată cu succes',
            'payment-method-error' => 'Eroare la salvarea metodei de plată',
            'order-placed' => 'Comanda a fost plasată cu succes',
            'order-redirect-required' => 'Această metodă de plată necesită ca cumpărătorul să finalizeze plata în gateway. Redirecționați-l către redirectUrl; comanda este creată după ce gateway-ul confirmă plata.',
            'payment-started' => 'Plata a fost inițiată. Trimiteți clientul la procesatorul de plăți.',
            'payment-not-online' => 'Metoda de plată selectată nu necesită plată online. Plasați comanda direct.',
            'payment-not-configured' => 'Această metodă de plată nu este configurată.',
            'payment-currency-unsupported' => 'Această metodă de plată nu acceptă moneda magazinului. Monede acceptate: :currencies.',
            'payment-method-mismatch' => 'Metoda de plată nu corespunde celei salvate în coș.',
            'payment-initiation-failed' => 'Plata nu a putut fi inițiată. Încercați din nou sau alegeți altă metodă de plată.',
            'paypal-smart-button-payment-flow' => 'Plățile PayPal Smart Button se inițiază cu cart/payments/initiate și se confirmă cu cart/payments/confirm, nu se plasează direct.',
            'payment-reference-not-found' => 'Nu a fost găsită nicio plată pentru această referință.',
            'payment-reference-required' => 'Trimiteți referința returnată la inițierea plății.',
            'payment-no-confirmation' => 'Metoda de plată selectată nu necesită confirmare.',
            'razorpay-fields-required' => 'ID-ul comenzii, ID-ul plății și semnătura Razorpay sunt obligatorii.',
            'paypal-order-id-required' => 'ID-ul comenzii PayPal este obligatoriu pentru a confirma o plată PayPal Smart Button.',
            'payment-not-verified' => 'Plata nu a putut fi verificată.',
            'payment-confirmed' => 'Plata a fost confirmată și comanda a fost plasată.',
            'payment-pending' => 'Plata nu a fost încă finalizată. Nu a fost plasată nicio comandă.',
            'payment-awaiting-confirmation' => 'Comanda a fost plasată. PayPal nu a confirmat încă plata.',
            'order-creation-failed' => 'Crearea comenzii a eșuat: ID-ul comenzii este null sau comanda nu a fost salvată',
            'order-retrieval-failed' => 'Preluarea comenzii create a eșuat',
            'order-creation-error' => 'Crearea comenzii a eșuat',
            'cart-empty' => 'Coșul este gol',
            'account-suspended' => 'Contul dumneavoastră a fost suspendat. Vă rugăm să contactați asistența.',
            'account-inactive' => 'Contul dumneavoastră este inactiv. Vă rugăm să contactați asistența.',
            'minimum-order-not-met' => 'Valoarea minimă a comenzii este :amount',
            'guest-checkout-not-allowed' => 'Vă rugăm să vă autentificați pentru a finaliza comanda. Finalizarea comenzii ca vizitator nu este disponibilă pentru acest coș.',
            'email-required' => 'Adresa de e-mail este obligatorie pentru crearea comenzii',
            'unknown-operation' => 'Operațiune de finalizare a comenzii necunoscută',
        ],

        'customer-addresses' => [
            'token-required' => 'Tokenul este necesar pentru preluarea adreselor clientului',
            'invalid-or-expired-token' => 'Token invalid sau expirat',
            'token-validation-failed' => 'Validarea tokenului a eșuat',
        ],

        'product' => [
            'not-found' => 'Produsul nu a fost găsit',
            'not-found-with-sku' => 'Nu a fost găsit niciun produs cu acest SKU',
            'not-found-with-url-key' => 'Nu a fost găsit niciun produs cu această cheie URL',
            'parameters-required' => 'Trebuie furnizat cel puțin unul dintre următorii parametri: "sku", "id", "urlKey"',
            'type' => 'Tip produs',
            'attribute-family' => 'Familie de atribute',
            'sku' => 'SKU',
            'name' => 'Nume',
            'description' => 'Descriere',
            'short-description' => 'Descriere scurtă',
            'status' => 'Stare',
            'new' => 'Nou',
            'featured' => 'Recomandat',
            'price' => 'Preț',
            'special-price' => 'Preț special',
            'weight' => 'Greutate',
            'cost' => 'Cost',
            'length' => 'Lungime',
            'width' => 'Lățime',
            'height' => 'Înălțime',
            'color' => 'Culoare',
            'size' => 'Mărime',
            'brand' => 'Marcă',
            'super-attributes' => 'Super atribute',
            'id-required' => 'ID-ul produsului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/products/1" sau un ID numeric',
        ],

        'downloadable-product' => [
            'download-link-not-found' => 'Linkul de descărcare nu a fost găsit sau a expirat',
            'purchased-link-not-found' => 'Linkul achiziționat nu a fost găsit',
            'file-not-found' => 'Fișierul nu a fost găsit',
            'download-successful' => 'Fișierul este gata de descărcare',
            'token-required' => 'Tokenul de descărcare este obligatoriu',
            'invalid-token' => 'Token de descărcare invalid sau expirat',
            'token-expired' => 'Tokenul de descărcare a expirat. Vă rugăm să generați un token nou',
            'access-denied' => 'Acces refuzat: nu aveți permisiunea de a descărca acest fișier',
            'redirect-external-url' => 'Redirecționare către URL-ul extern de descărcare',
            'file-error' => 'A apărut o eroare la procesarea cererii de descărcare',
            'unauthorized-access' => 'Acces neautorizat la resursa de descărcare',
            'unauthenticated' => 'Neautorizat: este necesară autentificarea clientului',
            'link-id-required' => 'downloadableLinkPurchasedId este obligatoriu',
            'link-not-found' => 'Linkul descărcabil nu a fost găsit',
            'not-owner' => 'Neautorizat: acest link de descărcare nu vă aparține',
            'pending' => 'Descărcarea este în așteptare. Vă rugăm să așteptați facturarea comenzii.',
            'limit-exceeded' => 'Limita de descărcări a fost depășită',
            'no-downloads-left' => 'Nu mai sunt descărcări disponibile',
        ],

        'booking-slot' => [
            'id-required' => 'ID-ul produsului de rezervare este obligatoriu.',
            'date-required' => 'Data este obligatorie.',
            'product-not-found' => 'Produsul de rezervare nu a fost găsit.',
            'invalid-type' => 'Acest tip de rezervare nu este acceptat.',
            'invalid-time-range' => 'Interval orar invalid.',
            'invalid-time-format' => 'Format de oră invalid.',
        ],

        'resolver' => [
            'no-resolve-info' => 'GraphQL ResolveInfo nu este disponibil în context. Nu se poate determina clasa modelului.',
            'unknown-resource-class' => 'Nu se poate determina clasa resursei din tipul returnat GraphQL',
        ],

        'docs' => [
            'openapi-unavailable' => 'OpenAPI Factory nu a putut fi instanțiat',
        ],

        'locale' => [
            'id-required' => 'ID-ul limbii este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/locales/1" sau un ID numeric',
            'not-found' => 'Limba nu a fost găsită',
        ],

        'search' => [
            'query-required' => 'Termenul de căutare este obligatoriu.',
        ],

        'url-resolver' => [
            'path-required' => 'Calea este obligatorie.',
            'not-found' => 'Nimic nu corespunde acestei căi.',
        ],

        'category' => [
            'id-required' => 'ID-ul categoriei este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/categories/1" sau un ID numeric',
            'not-found' => 'Categoria nu a fost găsită',
        ],

        'compare-item' => [
            'id-required' => 'ID-ul articolului de comparat este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/compare-items/1" sau un ID numeric',
            'not-found' => 'Articolul de comparat nu a fost găsit',
            'product-id-required' => 'ID-ul produsului este obligatoriu',
            'customer-id-required' => 'ID-ul clientului este obligatoriu',
            'product-not-found' => 'Produsul nu a fost găsit',
            'customer-not-found' => 'Clientul nu a fost găsit',
            'already-exists' => 'Acest produs se află deja în lista de comparare',
            'delete-all-success' => 'Toate articolele de comparat au fost eliminate cu succes',
        ],

        'wishlist' => [
            'id-required' => 'ID-ul articolului din lista de dorințe este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/wishlists/1" sau un ID numeric',
            'not-found' => 'Articolul din lista de dorințe nu a fost găsit',
            'product-id-required' => 'ID-ul produsului este obligatoriu',
            'customer-id-required' => 'ID-ul clientului este obligatoriu',
            'product-not-found' => 'Produsul nu a fost găsit',
            'product-disabled' => 'Acest produs este dezactivat momentan',
            'customer-not-found' => 'Clientul nu a fost găsit',
            'already-exists' => 'Acest produs se află deja în lista de dorințe',
            'added' => 'Articolul a fost adăugat cu succes în lista de dorințe',
            'removed' => 'Articolul a fost eliminat cu succes din lista de dorințe',
            'product-removed' => 'Produsul a fost eliminat',
            'wishlist-item-id-required' => 'ID-ul articolului din lista de dorințe este obligatoriu',
            'invalid-quantity' => 'Cantitatea trebuie să fie mai mare decât 0',
            'move-to-cart-missing-options' => 'Produsul are opțiuni obligatorii lipsă. Vă rugăm să îl configurați manual',
            'moved-to-cart-success' => 'Articolul a fost mutat în coș cu succes',
            'delete-all-success' => 'Toate articolele din lista de dorințe au fost eliminate cu succes',
        ],

        'gdpr' => [
            'disabled' => 'Cererile de date GDPR sunt dezactivate. Vă rugăm să activați GDPR din configurația de administrare.',
            'unauthenticated' => 'Trebuie să fiți autentificat pentru a gestiona cererile de date GDPR.',
            'not-found' => 'Cererea de date GDPR nu a fost găsită',
            'type-required' => 'Tipul cererii este obligatoriu',
            'type-invalid' => 'Tipul cererii trebuie să fie "delete" sau "update"',
            'message-required' => 'Mesajul este obligatoriu',
            'raised' => 'Cererea dumneavoastră de date GDPR a fost înregistrată cu succes.',
            'revoked' => 'Cererea dumneavoastră de date GDPR a fost revocată cu succes.',
            'revoke-not-allowed' => 'Această cerere de date GDPR nu mai poate fi revocată.',
            'deleted' => 'Cererea dumneavoastră de date GDPR a fost ștearsă cu succes.',
        ],

        'section' => [
            'id-required' => 'ID-ul secțiunii este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/sections/1" sau un ID numeric',
            'not-found' => 'Secțiunea nu a fost găsită',
        ],

        'install' => [
            'starting' => 'Se pornește instalarea API Platform...',
            'completed-success' => '✓ Instalarea API Platform a fost finalizată cu succes!',
            'failed' => '✗ Instalarea a eșuat: ',

            'provider-already-registered' => 'ℹ Service Provider-ul este deja înregistrat',
            'provider-not-registered' => '⚠ Service Provider-ul nu a putut fi înregistrat automat. Adăugați manual :provider în bootstrap/providers.php.',
            'provider-registered' => '✓ Service Provider-ul a fost înregistrat în bootstrap/providers.php',
            'provider-file-not-found' => 'Fișierul nu a fost găsit: :file',
            'provider-permission-denied' => 'Permisiune refuzată: nu se poate scrie în :file. Vă rugăm să verificați permisiunile fișierului.',

            'config-already-exists' => 'ℹ Fișierul de configurare există deja',
            'config-published' => '✓ Configurația API Platform a fost publicată în config/',
            'config-source-not-found' => 'Fișierul de configurare sursă nu a fost găsit: :file',
            'config-permission-denied' => 'Permisiune refuzată: nu se poate scrie în :directory. Vă rugăm să verificați permisiunile directorului.',

            'translatable-not-found' => 'ℹ TranslatableModel nu a fost găsit - se omite',
            'translatable-already-abstract' => 'ℹ TranslatableModel este deja abstract',
            'translatable-made-abstract' => '✓ TranslatableModel a fost făcut abstract',
            'translatable-permission-denied' => 'Permisiune refuzată: nu se poate scrie în :file. Vă rugăm să verificați permisiunile fișierului.',

            'providers-already-registered' => 'ℹ Providerii API Platform sunt deja înregistrați',
            'providers-registered' => '✓ Providerii API Platform au fost înregistrați în bootstrap/app.php',
            'providers-file-not-found' => 'Fișierul nu a fost găsit: :file',
            'providers-permission-denied' => 'Permisiune refuzată: nu se poate scrie în :file. Vă rugăm să verificați permisiunile fișierului.',
            'providers-not-found' => 'Nu s-a găsit crearea Application în bootstrap/app.php',

            'assets-published' => '✓ Resursele pachetului au fost publicate',
            'running-migrations' => 'Se rulează migrările bazei de date...',
            'migrations-completed' => '✓ Migrările bazei de date au fost finalizate',
            'clearing-caches' => 'Se golesc și se optimizează cache-urile...',
            'caches-optimized' => '✓ Cache-urile au fost golite și optimizate',
            'generating-api-key' => 'Se generează cheia API...',
            'api-key-generated' => '✓ Cheia API a fost generată cu succes',
            'api-key-already-exists' => 'ℹ Cheia API implicită a magazinului există deja - se omite generarea',

            'migrations-error' => 'Migrările bazei de date au eșuat.',
            'migrations-error-running' => 'Eroare la rularea migrărilor bazei de date: :error',
            'cache-clear-error' => 'Golirea cache-ului a eșuat.',
            'cache-optimize-error' => 'Optimizarea a eșuat.',
            'cache-error' => 'Eroare la golirea și optimizarea cache-urilor: :error',
            'api-key-generation-error' => 'Generarea cheii API a eșuat.',
            'api-key-error' => 'Eroare la generarea cheii API: :error',

            'key-management-required' => '--key este obligatoriu pentru acțiunea :action',
            'key-rotation-error' => 'Eroare la rotirea cheii: :error',
            'key-deactivation-error' => 'Eroare la dezactivarea cheii: :error',
            'key-not-found' => 'Cheia API nu a fost găsită: :identifier',

            'maintenance-starting' => '🔄 Se pornește întreținerea cheilor API...',
            'maintenance-complete' => '✅ Întreținerea cheilor API a fost finalizată',
            'cleanup-expired-keys' => '🧹 Se curăță cheile expirate...',
            'cleanup-expired-none' => '   ℹ️ Nu există chei expirate de curățat',
            'invalidate-deprecated' => '⚠️ Se invalidează cheile depreciate...',
            'invalidate-deprecated-none' => '   ℹ️ Nu există chei depreciate de invalidat',
            'notify-expiring' => '📧 Se trimit notificările de expirare...',
            'notify-expiring-none' => '   ℹ️ Nu există chei care necesită notificări',

            'key-rotated-success' => '✅ Cheia a fost rotită cu succes!',
            'key-deactivated-success' => '✅ Cheia a fost dezactivată cu succes!',
            'deactivation-cancelled' => 'Dezactivarea a fost anulată.',
            'cleanup-cancelled' => 'Curățarea a fost anulată.',

            'key-status-title' => 'Starea cheii: :name',
            'key-status-active' => 'Activă: :status',
            'key-status-usable' => 'Utilizabilă: :status',
            'key-status-expired' => 'Expirată: :status',
            'key-status-deprecated' => 'Depreciată: :status',
            'key-status-expires-at' => 'Expiră la: :expires',
            'key-status-days-until-expiry' => 'Zile până la expirare: :days',
            'key-status-last-used' => 'Ultima utilizare: :date',
            'key-status-rotated-from' => 'Rotită din: :key',
            'key-status-rotated-keys' => 'Chei rotite din aceasta: :count',

            'policy-compliance-summary' => 'Rezumatul conformității cu politica de rotire a cheilor API',
            'available-actions' => 'Acțiuni disponibile: rotate, deactivate, cleanup, status, expiring, unused, summary',

            'asset-linked-success' => '✓ Resursele API Platform au fost legate cu succes',
            'symlink-create-failed' => 'Nu s-a putut crea legătura simbolică, se copiază resursele...',
            'asset-copy-warning' => 'Avertisment: resursele API Platform nu au putut fi legate sau copiate. Poate fi necesară configurarea manuală.',
            'asset-copied-success' => '✓ Resursele API Platform au fost copiate cu succes',

            'key-name-required' => 'Numele cheii storefront nu poate fi gol.',
            'key-generated-success' => 'Cheia storefront a fost generată cu succes!',
            'key-details' => 'Detaliile cheii:',
            'key-secure-warning' => 'Păstrați această cheie în siguranță! Va fi folosită în antetul X-STOREFRONT-KEY.',
            'key-share-warning' => 'Nu partajați această cheie public și nu o includeți în sistemul de control al versiunilor.',

            'key-already-exists' => 'O cheie storefront cu numele \':name\' există deja.',
            'cleanup-success' => '✅ Au fost curățate :count chei expirate',
            'confirm-cleanup' => 'Această acțiune va șterge logic toate cheile expirate. Continuați?',
            'confirm-deactivate' => 'Sigur doriți să dezactivați cheia: :name?',

            'old-key' => 'Cheia veche: :name',
            'old-key-id' => 'ID-ul cheii vechi: :id',
            'deprecation-date' => 'Data deprecierii: :date',
            'new-key' => 'Cheia nouă: :name',
            'new-key-id' => 'ID-ul cheii noi: :id',
            'new-key-value' => 'Valoarea cheii noi: :key',
            'expires-at' => 'Expiră la: :date',
            'invalid-action' => 'Acțiune invalidă: :action',
            'key-active' => 'Activă: :status',
            'key-usable' => 'Utilizabilă: :status',
            'key-expired' => 'Expirată: :status',
            'key-deprecated' => 'Depreciată: :status',
            'key-field-id' => 'ID',
            'key-field-name' => 'Nume',
            'key-field-key' => 'Cheie',
            'key-field-rate-limit' => 'Limită de rată',
            'key-field-status' => 'Stare',
            'key-days' => ' zile',
            'key-never' => 'Niciodată',
            'key-requests-minute' => ' cereri/minut',
            'key-unlimited' => 'Nelimitat',
            'rate-limit-exceeded' => 'Limita de rată solicitată depășește maximul permis de :max. Se setează la :max cereri/minut.',

            'vendor-path-not-found' => 'Calea vendor a API Platform nu a fost găsită la: :path',
            'assets-already-linked' => 'Resursele API Platform sunt deja legate la: :path',
            'no-keys-expiring' => 'Nicio cheie nu expiră în următoarele :days zile',
            'keys-expiring-title' => 'Chei care expiră în următoarele :days zile:',
            'key-display-format' => '• :name (ID: :id)',
            'key-expires-display' => '  Expiră: :date (:days zile rămase)',
            'no-unused-keys' => 'Nu au fost găsite chei neutilizate (> :days zile)',
            'unused-keys-title' => 'Chei neutilizate (> :days zile):',
            'key-last-used-display' => '  Ultima utilizare: :date',
            'total-keys' => 'Total chei: :count',
            'valid-keys' => 'Chei valide: :count',
            'expired-keys' => 'Chei expirate: :count',
            'deprecated-keys' => 'Chei depreciate: :count',
            'keys-expiring-soon' => 'Chei care expiră curând (7 zile): :count',
            'unused-keys-summary' => 'Chei neutilizate (90 de zile): :count',
            'recently-rotated' => 'Rotite recent (30 de zile): :count',
            'cleanup-success-message' => '   ✅ Au fost curățate :count chei expirate',
            'invalidate-success-message' => '   ✅ Au fost invalidate :count chei depreciate',
            'notify-success-message' => '   ✅ Au fost trimise :count notificări de expirare',
            'notify-failed-message' => '   ⚠️ Notificarea despre :key a eșuat: :error',
            'process-exit-code' => 'Procesul s-a încheiat cu codul de ieșire :code (:text).',
            'publish-assets-warning' => 'Avertisment: resursele pachetului nu au putut fi publicate. :error',
            'env-file-not-found' => 'Fișierul .env nu a fost găsit. Creați-l înainte de instalare.',
            'env-permission-denied' => 'Fișierul .env nu poate fi scris. Verificați-i permisiunile.',
            'env-config-saved' => '✓ Configurația de mediu API Platform a fost salvată cu succes',
            'api-endpoints' => 'Endpoint-uri API:',
            'api-documentation' => 'Documentație API: :url',
            'api-landing-page' => 'Pagina de pornire API: :url',
            'graphql-playground' => 'GraphQL Playground: :url',
            'rest-api-storefront' => 'Swagger REST API Storefront: :url',
            'rest-api-admin' => 'Swagger REST API Admin: :url',
            'generating-jwt-keys' => 'Se generează cheile de semnare JWT pentru tokenurile API de administrare...',
            'jwt-keys-generated' => '✓ Cheile de semnare JWT sunt gata',
            'jwt-keys-warning' => 'Avertisment: cheile de semnare JWT nu au putut fi generate. Rulați manual php artisan bagisto-api:jwt-keys. :error',
            'admin-login' => 'Autentificare API de administrare: :url',
            'admin-api-tokens' => 'Tokenuri API de administrare (integrări de server): :url',
            'key-rotation-invalid-key' => 'Nu se poate roti o cheie invalidă sau expirată',
            'env-file-not-found' => 'Fișierul .env nu a fost găsit',
            'env-permission-denied' => 'Permisiune refuzată: nu se poate scrie în fișierul .env. Verificați permisiunile fișierului.',
        ],

        'attribute-translation' => [
            'id-required' => 'ID-ul traducerii atributului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/attribute-translations/1" sau un ID numeric',
            'not-found' => 'Traducerea atributului nu a fost găsită',
        ],

        'currency' => [
            'id-required' => 'ID-ul monedei este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/currencies/1" sau un ID numeric',
            'not-found' => 'Moneda nu a fost găsită',
        ],

        'customer-address' => [
            'id-required' => 'ID-ul adresei clientului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-addresses/1" sau un ID numeric',
        ],

        'customer-order-shipment-item' => [
            'id-required' => 'ID-ul articolului din expediere este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/customer-order-shipment-items/1" sau un ID numeric',
            'not-found' => 'Articolul din expediere nu a fost găsit',
        ],

        'page' => [
            'id-required' => 'ID-ul paginii este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/pages/1" sau un ID numeric',
            'not-found' => 'Pagina nu a fost găsită',
        ],

        'page-translation' => [
            'id-required' => 'ID-ul traducerii paginii este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/page-translations/1" sau un ID numeric',
            'not-found' => 'Traducerea paginii nu a fost găsită',
        ],

        'product-bundle-option' => [
            'id-required' => 'ID-ul opțiunii pachetului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-bundle-options/1" sau un ID numeric',
            'not-found' => 'Opțiunea pachetului nu a fost găsită',
        ],

        'product-bundle-option-product' => [
            'id-required' => 'ID-ul produsului opțiunii pachetului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-bundle-option-products/1" sau un ID numeric',
            'not-found' => 'Produsul opțiunii pachetului nu a fost găsit',
        ],

        'product-downloadable-link' => [
            'id-required' => 'ID-ul linkului descărcabil este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-downloadable-links/1" sau un ID numeric',
            'not-found' => 'Linkul descărcabil nu a fost găsit',
        ],

        'product-downloadable-sample' => [
            'id-required' => 'ID-ul mostrei descărcabile este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-downloadable-samples/1" sau un ID numeric',
            'not-found' => 'Mostra descărcabilă nu a fost găsită',
        ],

        'product-grouped-product' => [
            'id-required' => 'ID-ul produsului grupat este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-grouped-products/1" sau un ID numeric',
            'not-found' => 'Produsul grupat nu a fost găsit',
        ],

        'product-images' => [
            'id-required' => 'ID-ul imaginii produsului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-images/1" sau un ID numeric',
            'not-found' => 'Imaginea produsului nu a fost găsită',
        ],

        'product-videos' => [
            'id-required' => 'ID-ul videoclipului produsului este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/product-videos/1" sau un ID numeric',
            'not-found' => 'Videoclipul produsului nu a fost găsit',
        ],

        'theme-customization' => [
            'id-required' => 'ID-ul personalizării temei este obligatoriu',
            'invalid-id-format' => 'Format de ID invalid. Se așteaptă un format IRI precum "/api/shop/theme-customizations/1" sau un ID numeric',
            'not-found' => 'Personalizarea temei nu a fost găsită',
        ],

        'unknown-resource' => [
            'id-required' => 'ID-ul resursei este obligatoriu',
            'not-found' => 'Resursa nu a fost găsită',
        ],
    ],

    'admin' => [
        'profile' => [
            'unauthenticated' => 'Nu sunteți autentificat.',
        ],

        'dashboard' => [
            'invalid-type' => 'Tip de statistică necunoscut pentru tabloul de bord. Tipuri valide: over-all, today, stock-threshold-products, total-sales, top-selling-products, top-customers.',
        ],

        'rma' => [
            'not-found' => 'Cererea de retur nu a fost găsită.',
            'invalid-input' => 'Detaliile returului lipsesc sau sunt invalide.',
            'invalid-order' => 'Comanda selectată nu este validă.',
            'invalid-item' => 'Articolul selectat nu este eligibil pentru retur.',
            'invalid-resolution-type' => 'Tipul de soluționare trebuie să fie "return" sau "cancel_items".',
            'qty-exceeds' => 'Cantitatea solicitată depășește cantitatea returnabilă.',
            'created' => 'Cererea de retur a fost creată cu succes.',
            'status-updated' => 'Starea returului a fost actualizată cu succes.',
            'invalid-status' => 'Stare de retur invalidă.',
            'reopened' => 'Cererea de retur a fost redeschisă cu succes.',
            'reopen-not-allowed' => 'Această cerere de retur nu poate fi redeschisă.',
            'refund-failed' => 'Rambursarea nu a putut fi creată pentru acest retur.',
            'message-sent' => 'Mesajul a fost trimis cu succes.',
            'no-permission' => 'Nu aveți permisiunea de a efectua această acțiune.',
            'reason-not-found' => 'Motivul returului nu a fost găsit.',
            'reason-deleted' => 'Motivul returului a fost șters cu succes.',
            'status-not-found' => 'Starea de retur nu a fost găsită.',
            'status-deleted' => 'Starea de retur a fost ștearsă cu succes.',
            'status-default-undeletable' => 'O stare de retur implicită nu poate fi ștearsă.',
            'rule-not-found' => 'Regula de retur nu a fost găsită.',
            'rule-deleted' => 'Regula de retur a fost ștearsă cu succes.',
            'custom-field-not-found' => 'Câmpul personalizat de retur nu a fost găsit.',
            'custom-field-deleted' => 'Câmpul personalizat de retur a fost șters cu succes.',
            'custom-field-options-required' => 'Este necesară cel puțin o opțiune pentru acest tip de câmp.',
            'mass-indices-required' => 'Este necesar cel puțin un id.',
            'mass-delete-success' => 'Elementele selectate au fost șterse.',
            'mass-update-success' => 'Elementele selectate au fost actualizate.',
            'mass-value-invalid' => 'Valoarea stării trebuie să fie 0 sau 1.',
            'image-not-found' => 'Imaginea returului nu a fost găsită.',
            'attachment-not-found' => 'Atașamentul mesajului nu a fost găsit.',
        ],

        'eu-withdrawal' => [
            'not-found' => 'Declarația de retragere nu a fost găsită.',
            'no-permission' => 'Nu aveți permisiunea de a gestiona retragerile UE.',
            'declined' => 'Retragerea a fost marcată ca refuzată.',
            'refunded' => 'Retragerea a fost marcată ca rambursată.',
            'confirmation-resent' => 'E-mailul de confirmare a fost retrimis cu succes.',
            'confirmation-failed' => 'E-mailul de confirmare nu a putut fi trimis.',
        ],

        'reporting' => [
            'invalid-entity' => 'Entitate de raportare necunoscută.',
            'invalid-type' => 'Tip de statistică de raportare necunoscut pentru această entitate.',
            'export-format-unsupported' => 'Sunt acceptate doar formatele de export csv, xls și xlsx.',
        ],

        'configuration' => [
            'unauthenticated' => 'Nu sunteți autentificat.',
            'no-permission' => 'Nu aveți permisiunea de a actualiza configurația.',
            'slug-required' => 'Parametrul de interogare `slug` este obligatoriu.',
            'slug-not-found' => 'Nu este înregistrată nicio secțiune de configurare pentru slug-ul dat.',
            'values-required' => 'Este necesară cel puțin o valoare în `values`.',
            'scope-escape' => 'Cheia `:key` se află în afara subarborelui slug-ului solicitat.',
            'unknown-field' => 'Cheia `:key` nu este un câmp de configurare înregistrat.',
            'validation-failed' => 'Una sau mai multe valori de configurare nu au trecut validarea.',
            'file-upload-rest-only' => 'Încărcarea fișierelor binare pentru câmpul `:field` este acceptată doar prin endpoint-ul REST multipart, nu prin GraphQL.',
            'custom-view-readonly' => 'Câmpul `:field` este un câmp personalizat randat prin blade și nu poate fi actualizat prin API.',
            'update-success' => 'Configurația a fost actualizată cu succes.',
        ],

        'customer' => [
            'not-found' => 'Clientul nu a fost găsit.',
            'no-permission' => 'Nu aveți permisiunea de a efectua această acțiune.',
            'has-active-orders' => 'Clientul are comenzi în așteptare sau în procesare și nu poate fi șters.',
            'deleted' => 'Clientul a fost șters cu succes.',
            'mass-delete-indices-required' => 'Este necesar cel puțin un id de client.',
            'mass-delete-success' => 'Clienții au fost șterși.',
            'mass-update-indices-required' => 'Este necesar cel puțin un id de client.',
            'mass-update-value-invalid' => 'Valoarea stării trebuie să fie 0 sau 1.',
            'mass-update-success' => 'Starea clientului a fost actualizată.',

            'address' => [
                'not-found' => 'Adresa nu a fost găsită.',
                'not-owned' => 'Această adresă nu aparține clientului specificat.',
                'customer-id-required' => 'customerId este obligatoriu pentru identificarea proprietarului adresei.',
                'deleted' => 'Adresa a fost ștearsă cu succes.',
            ],

            'note' => [
                'empty' => 'Textul notei este obligatoriu.',
                'created' => 'Nota a fost adăugată cu succes.',
            ],

            'review' => [
                'not-found' => 'Recenzia nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a efectua această acțiune.',
                'invalid-status' => 'Starea trebuie să fie una dintre: pending, approved, disapproved.',
                'updated' => 'Recenzia a fost actualizată cu succes.',
                'deleted' => 'Recenzia a fost ștearsă cu succes.',
                'mass-delete-indices-required' => 'Este necesar cel puțin un id de recenzie.',
                'mass-delete-success' => 'Recenziile au fost șterse.',
                'mass-update-indices-required' => 'Este necesar cel puțin un id de recenzie.',
                'mass-update-value-invalid' => 'Valoarea stării trebuie să fie una dintre: pending, approved, disapproved.',
                'mass-update-success' => 'Starea recenziei a fost actualizată.',
            ],

            'group' => [
                'not-found' => 'Grupul de clienți nu a fost găsit.',
                'deleted' => 'Grupul de clienți a fost șters cu succes.',
                'is-system' => 'Grupurile de clienți de sistem nu pot fi șterse.',
                'has-customers' => 'Grupul de clienți are clienți asociați și nu poate fi șters.',
                'system-code-immutable' => 'Codul unui grup de clienți de sistem nu poate fi modificat.',
                'system-flag-immutable' => 'Indicatorul is_user_defined al unui grup de clienți de sistem nu poate fi modificat.',
                'mass-delete-indices-required' => 'Este necesar cel puțin un id de grup de clienți.',
                'mass-delete-success' => 'Grupurile de clienți au fost șterse.',
            ],

            'gdpr' => [
                'not-found' => 'Cererea GDPR nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a efectua această acțiune.',
                'deleted' => 'Cererea GDPR a fost ștearsă cu succes.',
                'invalid-status' => 'Starea trebuie să fie una dintre: pending, processing, declined, approved, revoked.',
                'no-changes' => 'Este necesar cel puțin unul dintre stare sau mesaj.',
                'already-processed' => 'Această cerere GDPR a fost deja procesată și nu poate fi rulată din nou.',

                'process' => [
                    'approved' => 'Cererea GDPR a fost aprobată.',
                    'deleted' => 'Cererea GDPR a fost aprobată și clientul a fost șters.',
                ],
            ],
        ],

        'order' => [
            'not-found' => 'Comanda nu a fost găsită.',

            'reorder' => [
                'success' => 'Comanda a fost plasată din nou cu succes. A fost creat un nou coș ciornă.',
                'cannot-reorder' => 'Această comandă nu poate fi plasată din nou (comandă de vizitator sau unul ori mai multe articole nu mai pot fi vândute).',
                'failed' => 'Plasarea din nou a comenzii a eșuat. Vă rugăm să încercați din nou.',
                'guest-not-supported' => 'Plasarea din nou a comenzii nu este acceptată pentru comenzile vizitatorilor.',
                'items-not-saleable' => 'Unul sau mai multe articole din această comandă nu mai sunt disponibile pentru cumpărare.',
                'no-permission' => 'Nu aveți permisiunea de a crea comenzi.',
                'disabled-in-settings' => 'Plasarea din nou a comenzii de către administrator este dezactivată în setările magazinului.',
            ],

            'actions' => [
                'cancel' => [
                    'closed' => 'Comenzile închise nu pot fi anulate.',
                    'fraud' => 'Comenzile frauduloase nu pot fi anulate.',
                    'nothing-to-cancel' => 'Nu există nimic de anulat în această comandă.',
                    'already-processed' => 'Această comandă a fost deja facturată sau expediată și nu mai poate fi anulată. Puteți emite în schimb o rambursare.',
                    'no-permission' => 'Nu aveți permisiunea de a anula comenzi.',
                    'success' => 'Comanda a fost anulată cu succes.',
                    'failed' => 'Comanda nu a putut fi anulată.',
                ],

                'comment' => [
                    'empty' => 'Comentariul este obligatoriu.',
                    'success' => 'Comentariul a fost adăugat la comandă.',
                    'failed' => 'Comentariul nu a putut fi adăugat.',
                ],

                'invoice' => [
                    'closed' => 'Comenzile închise nu pot fi facturate.',
                    'fraud' => 'Comenzile frauduloase nu pot fi facturate.',
                    'nothing-to-invoice' => 'Nu există nimic de facturat în această comandă.',
                    'already-invoiced' => 'A fost deja generată o factură pentru această comandă.',
                    'paypal-standard-blocked' => 'Nu se pot crea facturi pentru comenzile plătite prin PayPal Standard.',
                    'no-permission' => 'Nu aveți permisiunea de a crea facturi.',
                    'items-required' => 'Este necesar cel puțin un articol cu o cantitate pozitivă.',
                    'qty-exceeds' => 'Cantitatea solicitată (:requested) depășește cantitatea disponibilă (:available) pentru SKU-ul :sku.',
                    'not-found' => 'Factura nu a fost găsită.',
                    'success' => 'Factura a fost creată cu succes.',
                    'failed' => 'Factura nu a putut fi creată.',
                    'pdf-failed' => 'PDF-ul facturii nu a putut fi generat.',
                    'email-invalid' => 'Este necesară o adresă de e-mail validă a destinatarului.',
                    'duplicate-sent' => 'E-mailul cu factura a fost trimis la :email.',
                    'mass-status-indices-required' => 'Este necesar cel puțin un id de factură.',
                    'mass-status-value-invalid' => 'Starea trebuie să fie una dintre: pending, paid, overdue.',
                    'mass-status-success' => 'Starea facturii a fost actualizată cu succes.',
                ],

                'shipment' => [
                    'closed' => 'Comenzile închise nu pot fi expediate.',
                    'fraud' => 'Comenzile frauduloase nu pot fi expediate.',
                    'nothing-to-ship' => 'Nu există nimic de expediat în această comandă.',
                    'no-permission' => 'Nu aveți permisiunea de a expedia comenzi.',
                    'source-required' => 'Sursa de inventar este obligatorie.',
                    'items-required' => 'Este necesar cel puțin un articol cu o cantitate pozitivă.',
                    'qty-exceeds' => 'Cantitatea solicitată (:requested) depășește cantitatea disponibilă (:available) pentru SKU-ul :sku.',
                    'inventory-insufficient' => 'Stocul din sursa selectată este insuficient pentru SKU-ul :sku.',
                    'not-found' => 'Expedierea nu a fost găsită.',
                    'success' => 'Expedierea a fost creată cu succes.',
                    'failed' => 'Expedierea nu a putut fi creată.',
                ],

                'refund' => [
                    'closed' => 'Comenzile închise nu pot fi rambursate.',
                    'fraud' => 'Comenzile frauduloase nu pot fi rambursate.',
                    'nothing-to-refund' => 'Nu a mai rămas nimic de rambursat în această comandă.',
                    'no-permission' => 'Nu aveți permisiunea de a crea rambursări.',
                    'qty-exceeds' => 'Cantitatea solicitată (:requested) depășește cantitatea disponibilă (:available) pentru SKU-ul :sku.',
                    'amount-zero' => 'Suma de rambursat calculată este zero. Ajustați cantitatea, costul de livrare sau valorile de ajustare.',
                    'amount-exceeds-max' => 'Suma de rambursat (:amount) depășește suma maximă rambursabilă (:max).',
                    'not-found' => 'Rambursarea nu a fost găsită.',
                    'success' => 'Rambursarea a fost creată cu succes.',
                    'failed' => 'Rambursarea nu a putut fi creată.',
                ],
            ],
        ],

        'appearance' => [
            'no-permission' => 'Nu aveți permisiunea de a gestiona aspectul.',

            'theme' => [
                'not-found' => 'Tema nu a fost găsită.',
                'not-installed' => 'Această temă nu este instalată.',
                'channel-ids-required' => 'Este necesar cel puțin un canal.',
                'unknown-channel' => 'Unul sau mai multe canale nu există.',
                'activated' => 'Tema a fost activată cu succes.',
            ],

            'section' => [
                'not-found' => 'Secțiunea nu a fost găsită.',
                'invalid-payload' => 'Conținut de secțiune neacceptat.',
                'options-required' => 'Opțiunile sunt obligatorii.',
                'status-required' => 'Starea este obligatorie.',
                'section-ids-required' => 'Este necesară cel puțin o secțiune.',
                'reorder-single-scope' => 'Secțiunile pot fi reordonate doar în cadrul unei singure teme și al unui singur canal odată.',
                'reorder-incomplete' => 'Reordonarea necesită toate secțiunile temei și canalului, în ordinea în care trebuie afișate.',
                'unknown-section' => 'Una sau mai multe secțiuni nu există.',
                'file-required' => 'Este necesar un fișier.',
                'created' => 'Secțiunea a fost creată cu succes.',
                'updated' => 'Secțiunea a fost actualizată cu succes.',
                'deleted' => 'Secțiunea a fost ștearsă cu succes.',
                'draft-saved' => 'Modificările secțiunii au fost pregătite cu succes.',
                'status-staged' => 'Starea secțiunii a fost pregătită cu succes.',
                'order-staged' => 'Ordinea secțiunilor a fost pregătită cu succes.',
                'duplicated' => 'Secțiunea a fost copiată cu succes.',
                'published' => 'Modificările secțiunii au fost publicate cu succes.',
                'discarded' => 'S-a renunțat cu succes la modificările secțiunii.',
                'media-uploaded' => 'Fișierele media au fost încărcate cu succes.',
            ],
        ],

        'sales' => [
            'no-permission' => 'Nu aveți permisiunea de a vizualiza această resursă de vânzări.',

            'invoice' => [
                'not-found' => 'Factura nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a vizualiza facturile.',
            ],

            'shipment' => [
                'not-found' => 'Expedierea nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a vizualiza expedierile.',
            ],

            'refund' => [
                'not-found' => 'Rambursarea nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a vizualiza rambursările.',
                'export-format-unsupported' => 'Sunt acceptate doar exporturile csv, xls și xlsx.',
            ],

            'transaction' => [
                'not-found' => 'Tranzacția nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a vizualiza tranzacțiile.',

                'create' => [
                    'invoice-required' => 'Câmpul invoiceId este obligatoriu.',
                    'payment-method-required' => 'Câmpul paymentMethod este obligatoriu.',
                    'amount-invalid' => 'Câmpul sumă este obligatoriu și trebuie să fie numeric.',
                    'invoice-missing' => 'Factura specificată nu a putut fi găsită.',
                    'already-paid' => 'Această factură este deja plătită integral.',
                    'amount-exceeds' => 'Suma plății depășește totalul general al facturii.',
                    'amount-zero' => 'Suma plății trebuie să fie mai mare decât zero.',
                ],
            ],

            'booking' => [
                'not-found' => 'Rezervarea nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a vizualiza rezervările.',
            ],

            'export' => [
                'format-unsupported' => 'Sunt acceptate doar exporturile csv, xls și xlsx.',
            ],
        ],

        'cart' => [
            'not-found' => 'Coșul nu a fost găsit.',
            'not-draft' => 'Acest coș nu poate fi modificat prin API-ul de administrare.',
            'product-required' => 'productId este obligatoriu.',
            'product-not-found' => 'Produsul nu a fost găsit.',
            'booking-unsupported' => 'Produsele de tip rezervare nu pot fi adăugate la o comandă ciornă de administrator. Achizițiile de rezervări trebuie efectuate prin magazinul online al clientului.',
            'product-not-saleable' => 'Acest produs nu este disponibil pentru vânzare (stoc epuizat sau dezactivat) și nu poate fi adăugat la comandă.',
            'qty-required' => 'qty este obligatoriu și trebuie să fie un obiect nevid de forma itemId => cantitate.',
            'cart-item-required' => 'cartItemId este obligatoriu.',
            'item-added' => 'Articolul a fost adăugat în coș.',
            'item-add-failed' => 'Articolul nu a putut fi adăugat în coș.',
            'item-updated' => 'Articolele din coș au fost actualizate.',
            'item-update-failed' => 'Articolele din coș nu au putut fi actualizate.',
            'item-removed' => 'Articolul a fost eliminat din coș.',
            'item-remove-failed' => 'Articolul din coș nu a putut fi eliminat.',
            'address-saved' => 'Adresa a fost salvată.',
            'address-required' => 'Este necesară o adresă de facturare.',
            'address-incomplete' => 'Câmpul :field este obligatoriu pentru a salva adresa.',
            'coupon-code-required' => 'Este necesar un cod de cupon.',
            'coupon-applied' => 'Cuponul a fost aplicat.',
            'coupon-already-applied' => 'Cuponul este deja aplicat acestui coș.',
            'coupon-not-found' => 'Cuponul nu a fost găsit sau este inactiv.',
            'coupon-removed' => 'Cuponul a fost eliminat.',
            'coupon-error' => 'A apărut o eroare la aplicarea cuponului.',
            'unknown-error' => 'A apărut o eroare.',
            'draft-created' => 'Coșul ciornă a fost creat.',
            'draft-failed' => 'Coșul ciornă nu a putut fi creat.',
            'addresses-required-for-shipping' => 'Adresele trebuie salvate înainte de a selecta o metodă de livrare.',
            'shipping-required-for-payment' => 'Metoda de livrare trebuie selectată înainte de metoda de plată.',
            'shipping-method-required' => 'Metoda de livrare este obligatorie.',
            'shipping-method-saved' => 'Metoda de livrare a fost salvată.',
            'shipping-method-failed' => 'Metoda de livrare nu a putut fi salvată.',
            'payment-method-required' => 'Metoda de plată este obligatorie.',
            'payment-method-saved' => 'Metoda de plată a fost salvată.',
            'payment-method-failed' => 'Metoda de plată nu a putut fi salvată.',

            'place-order' => [
                'success' => 'Comanda a fost plasată cu succes.',
                'failed' => 'Comanda nu a putut fi plasată.',
                'error' => 'Comanda nu a putut fi plasată: coșul conține erori.',
                'minimum-order-error' => 'Valoarea minimă a comenzii este :amount. Adăugați mai multe articole înainte de a plasa comanda.',
                'empty-cart' => 'Coșul este gol — adăugați articole înainte de a plasa o comandă.',
                'addresses-required' => 'Adresele de facturare și de livrare trebuie salvate înainte de a plasa comanda.',
                'shipping-required' => 'Trebuie selectată o metodă de livrare înainte de a plasa comanda.',
                'payment-required' => 'Trebuie selectată o metodă de plată înainte de a plasa comanda.',
                'payment-method-unsupported' => 'Pentru comenzile plasate de administrator sunt acceptate doar cashondelivery și moneytransfer.',
            ],
        ],

        'product' => [
            'not-found' => 'Produsul nu a fost găsit.',

            'mass-delete-success' => 'Produsele au fost șterse cu succes.',
            'mass-update-status-success' => 'Starea produselor a fost actualizată cu succes.',
            'indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
            'indices-invalid' => 'Câmpul indices trebuie să fie un tablou de ID-uri de produs întregi.',
            'value-invalid' => 'Câmpul value este obligatoriu și trebuie să fie 0 sau 1.',
            'mass-delete-failed' => 'Unul sau mai multe produse nu au putut fi șterse.',
            'no-permission' => 'Nu aveți permisiunea de a gestiona produsele.',

            'copy-success' => 'Produsul a fost copiat cu succes.',
            'copy-failed' => 'Copierea produsului a eșuat.',
            'copy-variant-not-supported' => 'Variantele produselor configurabile nu pot fi copiate. Copiați în schimb produsul configurabil părinte.',

            'create' => [
                'created' => 'Produsul a fost creat cu succes.',
                'create-failed' => 'Crearea produsului a eșuat.',
                'sku-required' => 'Câmpul sku este obligatoriu.',
                'sku-unique' => 'Valoarea sku este deja folosită.',
                'sku-invalid' => 'Câmpul sku poate conține doar litere, cifre și cratime (de ex. "sp-001").',
                'attribute-family-required' => 'Câmpul attribute_family_id este obligatoriu.',
                'attribute-family-not-found' => 'Familia de atribute selectată nu există.',
                'type-required' => 'Câmpul type este obligatoriu.',
                'type-not-yet-supported' => 'Tipul de produs ":type" nu este acceptat de acest API. Tipuri permise: simple, virtual, downloadable, grouped, bundle, configurable, booking.',
                'super-attributes-required' => 'Câmpul super_attributes este obligatoriu când type=configurable. Furnizați o mapare de la codul (sau id-ul) atributului la option_ids, de ex. { "color": [1,2], "size": [4,5] }.',
                'super-attributes-invalid' => 'Câmpul super_attributes trebuie să fie o mapare nevidă de la codul (sau id-ul) atributului la o listă nevidă de option_ids.',
                'no-permission' => 'Nu aveți permisiunea de a crea produse.',
            ],

            'update' => [
                'updated' => 'Produsul a fost actualizat cu succes.',
                'update-failed' => 'Actualizarea produsului a eșuat.',
                'id-required' => 'Este necesar un id de produs.',
                'url-key-required' => 'Câmpul url_key nu poate fi gol.',
                'url-key-unique' => 'Valoarea url_key este deja folosită de un alt produs.',
                'special-price-invalid' => 'Câmpul special_price trebuie să fie un număr mai mic decât prețul.',
                'special-price-date-range-invalid' => 'Câmpul special_price_to trebuie să fie egal cu sau ulterior lui special_price_from.',
                'boolean-field-invalid' => 'Câmpul :field trebuie să fie 0 sau 1.',
                'categories-invalid' => 'Câmpul categories trebuie să fie un tablou de id-uri de categorii.',
                'channels-invalid' => 'Câmpul channels trebuie să fie un tablou de id-uri de canale.',
                'super-attributes-cannot-change' => 'super_attributes nu poate fi modificat după crearea produsului.',
                'sub-resource-stripped-images' => 'Imaginile trebuie gestionate prin POST /api/admin/catalog/products/{id}/images. Câmpul images a fost ignorat.',
                'sub-resource-stripped-inventories' => 'Stocurile trebuie gestionate prin PUT /api/admin/catalog/products/{id}/inventories. Câmpul inventories a fost ignorat.',
                'sub-resource-stripped-customer-group-prices' => 'Prețurile pe grupuri de clienți trebuie gestionate prin /api/admin/catalog/products/{id}/customer-group-prices. Câmpul customer_group_prices a fost ignorat.',
                'translations-single-locale' => 'A fost actualizată doar limba solicitată. Pentru a actualiza limba (limbile) :locales, trimiteți o cerere separată cu ?locale=<code> pentru fiecare.',
            ],

            'delete' => [
                'deleted' => 'Produsul a fost șters cu succes.',
                'delete-failed' => 'Ștergerea produsului a eșuat.',
            ],

            'image' => [
                'uploaded' => 'Imaginea produsului a fost încărcată cu succes.',
                'updated' => 'Imaginea produsului a fost actualizată cu succes.',
                'update-empty' => 'Trimiteți un text alternativ sau o poziție de actualizat.',
                'reordered' => 'Imaginile produsului au fost reordonate cu succes.',
                'deleted' => 'Imaginea produsului a fost ștearsă cu succes.',
                'image-required' => 'Este necesar un fișier imagine (câmpul multipart "image").',
                'image-invalid-type' => 'Tipul imaginii trebuie să fie unul dintre: bmp, jpeg, jpg, png, webp.',
                'image-too-large' => 'Imaginea este prea mare. Dimensiunea maximă permisă este de 4 MB.',
                'not-found' => 'Imaginea produsului nu a fost găsită.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona imaginile produselor.',
                'upload-failed' => 'Încărcarea imaginii produsului a eșuat.',
                'reorder-failed' => 'Reordonarea imaginilor produsului a eșuat.',
                'delete-failed' => 'Ștergerea imaginii produsului a eșuat.',
                'order-required' => 'Tabloul "order" este obligatoriu și nu trebuie să fie gol.',
                'order-invalid' => 'Fiecare intrare din "order" trebuie să fie un obiect cu id și position.',
                'id-not-on-product' => 'Imaginea :id nu aparține acestui produs.',
                'graphql-upload-unsupported' => 'Încărcarea imaginilor prin GraphQL nu este acceptată. Folosiți POST /api/admin/catalog/products/{product_id}/images cu multipart/form-data.',
            ],

            'downloadable' => [
                'file-required' => 'Este necesar un fișier (câmpul multipart "file").',
                'file-too-large' => 'Fișierul este prea mare. Dimensiunea maximă permisă este de 128 MB.',
                'upload-failed' => 'Încărcarea fișierului descărcabil a eșuat.',
                'file-not-found' => 'Nu a fost găsit niciun fișier stocat pentru acest produs și atribut.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona fișierele produselor descărcabile.',
            ],

            'video' => [
                'uploaded' => 'Videoclipul produsului a fost încărcat cu succes.',
                'deleted' => 'Videoclipul produsului a fost șters cu succes.',
                'video-required' => 'Este necesar un fișier video (câmpul multipart "video").',
                'video-invalid-type' => 'Tipul videoclipului trebuie să fie unul dintre: mp4, webm, ogg, mov.',
                'video-too-large' => 'Videoclipul este prea mare. Dimensiunea maximă permisă este de 100 MB.',
                'not-found' => 'Videoclipul produsului nu a fost găsit.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona videoclipurile produselor.',
                'upload-failed' => 'Încărcarea videoclipului produsului a eșuat.',
                'delete-failed' => 'Ștergerea videoclipului produsului a eșuat.',
                'graphql-upload-unsupported' => 'Încărcarea videoclipurilor prin GraphQL nu este acceptată. Folosiți POST /api/admin/catalog/products/{product_id}/videos cu multipart/form-data.',
            ],

            'inventory' => [
                'updated' => 'Stocurile produsului au fost salvate cu succes.',
                'inventories-required' => 'Câmpul inventories este obligatoriu și trebuie să fie o mapare nevidă de la inventory_source_id la cantitate.',
                'inventories-invalid' => 'Câmpul inventories trebuie să fie o mapare de la inventory_source_id (întreg pozitiv) la cantitate (întreg nenegativ).',
                'source-not-found' => 'Sursa de stoc :id nu există.',
                'qty-invalid' => 'Fiecare cantitate trebuie să fie un număr întreg nenegativ.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona stocurile produselor.',
                'not-found' => 'Produsul nu a fost găsit.',
            ],

            'customer-group-price' => [
                'created' => 'Prețul pe grup de clienți a fost adăugat cu succes.',
                'updated' => 'Prețul pe grup de clienți a fost actualizat cu succes.',
                'deleted' => 'Prețul pe grup de clienți a fost șters cu succes.',
                'qty-required' => 'Câmpul qty este obligatoriu.',
                'qty-invalid' => 'Câmpul qty trebuie să fie un număr întreg mai mare sau egal cu 1.',
                'value-type-required' => 'Câmpul value_type este obligatoriu.',
                'value-type-invalid' => 'Câmpul value_type trebuie să fie "fixed" sau "discount".',
                'value-required' => 'Câmpul value este obligatoriu.',
                'value-invalid' => 'Câmpul value trebuie să fie un număr nenegativ.',
                'customer-group-not-found' => 'Grupul de clienți selectat nu există.',
                'duplicate-qty-group' => 'Există deja un preț pe grup de clienți pentru această combinație (qty, customer_group_id) la acest produs.',
                'not-found' => 'Prețul pe grup de clienți nu a fost găsit.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona prețurile pe grupuri de clienți ale produselor.',
            ],
        ],

        'category' => [
            'not-found' => 'Categoria nu a fost găsită.',

            'created' => 'Categoria a fost creată cu succes.',
            'updated' => 'Categoria a fost actualizată cu succes.',
            'deleted' => 'Categoria a fost ștearsă cu succes.',
            'slug-required' => 'Câmpul slug este obligatoriu.',
            'slug-unique' => 'Valoarea slug este deja folosită.',
            'name-required' => 'Câmpul name este obligatoriu.',
            'position-required' => 'Câmpul position este obligatoriu.',
            'attributes-required' => 'Este necesar cel puțin un atribut filtrabil.',
            'description-required-for-mode' => 'Pentru modul de afișare ales este necesară o descriere.',
            'cannot-delete-root' => 'Categoriile rădăcină și categoriile rădăcină ale canalelor nu pot fi șterse.',
            'cannot-delete-channel-root' => 'Această categorie este rădăcina unui canal și nu poate fi ștearsă.',
            'parent-not-found' => 'Categoria părinte nu a fost găsită.',
            'cannot-move-into-self' => 'O categorie nu poate fi mutată în ea însăși sau într-una dintre subcategoriile sale.',
            'delete-failed' => 'Categoria nu a putut fi ștearsă.',
            'no-permission' => 'Nu aveți permisiunea de a gestiona categoriile.',
            'mass-delete-success' => 'Categoriile au fost șterse cu succes.',
            'mass-update-status-success' => 'Starea categoriilor a fost actualizată cu succes.',
            'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
            'mass-update-status-value-required' => 'Câmpul value este obligatoriu și trebuie să fie 0 sau 1.',
        ],

        'attribute' => [
            'not-found' => 'Atributul nu a fost găsit.',

            'create-success' => 'Atributul a fost creat cu succes.',
            'update-success' => 'Atributul a fost actualizat cu succes.',
            'delete-success' => 'Atributul a fost șters cu succes.',
            'delete-failed' => 'Atributul nu a putut fi șters.',
            'mass-delete-success' => 'Atributele au fost șterse cu succes.',
            'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',

            'code-immutable' => 'Codul atributului nu poate fi modificat după crearea atributului.',
            'type-immutable' => 'Tipul atributului nu poate fi modificat cât timp acesta are valori la produse.',
            'locale-scope-immutable' => 'Domeniul de limbă nu poate fi modificat cât timp atributul are valori la produse.',
            'system-attribute' => 'Atributele de sistem nu pot fi șterse.',
            'in-use-family' => 'Atributul face parte din una sau mai multe familii de atribute (ID-uri de grup: :ids). Eliminați-l mai întâi din acele familii.',

            'option-not-found' => 'Opțiunea atributului nu a fost găsită.',
            'option-not-supported' => 'Tipul de atribut ":type" nu acceptă opțiuni. Doar atributele select, multiselect și checkbox pot avea opțiuni.',
            'option-in-use' => 'Această opțiune este folosită de :count produs(e) și nu poate fi ștearsă.',
            'option-delete-success' => 'Opțiunea atributului a fost ștearsă cu succes.',
        ],

        'family' => [
            'not-found' => 'Familia de atribute nu a fost găsită.',

            'created' => 'Familia de atribute a fost creată cu succes.',
            'updated' => 'Familia de atribute a fost actualizată cu succes.',
            'deleted' => 'Familia de atribute a fost ștearsă cu succes.',
            'code-required' => 'Codul familiei este obligatoriu.',
            'code-unique' => 'Codul familiei trebuie să fie unic.',
            'name-required' => 'Numele familiei este obligatoriu.',
            'group-code-required' => 'Fiecare grup de atribute trebuie să aibă un cod.',
            'group-name-required' => 'Fiecare grup de atribute trebuie să aibă un nume.',
            'group-column-invalid' => 'Coloana fiecărui grup de atribute trebuie să fie 1 sau 2.',
            'group-name-duplicate' => 'Numele unui grup de atribute trebuie să fie unic în cadrul familiei de atribute.',
            'group-not-found' => 'Grupul de atribute nu a fost găsit în această familie de atribute.',
            'update-failed' => 'Familia de atribute nu a putut fi actualizată.',
            'create-failed' => 'Familia de atribute nu a putut fi creată.',
            'default-delete-error' => 'Familia de atribute implicită nu poate fi ștearsă.',
            'last-delete-error' => 'Este necesară cel puțin o familie de atribute.',
            'attribute-product-error' => 'Această familie de atribute este folosită de unul sau mai multe produse. Reatribuiți acele produse înainte de a o șterge.',
            'delete-failed' => 'Familia de atribute nu a putut fi ștearsă.',
            'no-permission' => 'Nu aveți permisiunea de a gestiona familiile de atribute.',
        ],

        'settings' => [
            'locale' => [
                'not-found' => 'Limba nu a fost găsită.',
                'created' => 'Limba a fost creată cu succes.',
                'updated' => 'Limba a fost actualizată cu succes.',
                'deleted' => 'Limba a fost ștearsă cu succes.',
                'cannot-delete-last' => 'Este necesară cel puțin o limbă — ultima limbă rămasă nu poate fi ștearsă.',
                'cannot-delete-channel-default' => 'Această limbă este limba implicită a unuia sau mai multor canale și nu poate fi ștearsă.',
                'delete-failed' => 'Limba nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona limbile.',
                'mass-delete-success' => 'Limbile au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
            ],

            'theme' => [
                'not-found' => 'Personalizarea temei nu a fost găsită.',
                'created' => 'Personalizarea temei a fost creată cu succes.',
                'updated' => 'Personalizarea temei a fost actualizată cu succes.',
                'deleted' => 'Personalizarea temei a fost ștearsă cu succes.',
                'delete-failed' => 'Personalizarea temei nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona personalizările temei.',
                'mass-delete-success' => 'Personalizările temei au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
                'mass-update-success' => 'Personalizările temei au fost actualizate cu succes.',
                'mass-update-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
                'mass-update-value-invalid' => 'Câmpul value trebuie să fie 0 sau 1.',
            ],

            'inventory-source' => [
                'not-found' => 'Sursa de stoc nu a fost găsită.',
                'created' => 'Sursa de stoc a fost creată cu succes.',
                'updated' => 'Sursa de stoc a fost actualizată cu succes.',
                'deleted' => 'Sursa de stoc a fost ștearsă cu succes.',
                'code-unique' => 'Există deja o sursă de stoc cu acest cod.',
                'last-delete-error' => 'Este necesară cel puțin o sursă de stoc — ultima sursă rămasă nu poate fi ștearsă.',
                'in-use' => 'Această sursă de stoc este referită de stocurile produselor și nu poate fi ștearsă.',
                'delete-failed' => 'Sursa de stoc nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona sursele de stoc.',
                'mass-delete-success' => 'Sursele de stoc au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
            ],

            'exchange-rate' => [
                'not-found' => 'Cursul de schimb nu a fost găsit.',
                'created' => 'Cursul de schimb a fost creat cu succes.',
                'updated' => 'Cursul de schimb a fost actualizat cu succes.',
                'deleted' => 'Cursul de schimb a fost șters cu succes.',
                'duplicate-pair' => 'Există deja un curs de schimb pentru această monedă țintă. Actualizați rândul existent sau ștergeți-l mai întâi.',
                'delete-failed' => 'Cursul de schimb nu a putut fi șters.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona cursurile de schimb.',
                'mass-delete-success' => 'Cursurile de schimb au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
                'update-rates-success' => 'Cursurile de schimb au fost actualizate cu succes.',
                'update-rates-failed' => 'Cursurile de schimb nu au putut fi actualizate de la furnizorul extern.',
                'provider-not-configured' => 'Nu este configurat niciun furnizor extern de cursuri de schimb.',
            ],

            'tax-rate' => [
                'not-found' => 'Cota de taxare nu a fost găsită.',
                'created' => 'Cota de taxare a fost creată cu succes.',
                'updated' => 'Cota de taxare a fost actualizată cu succes.',
                'deleted' => 'Cota de taxare a fost ștearsă cu succes.',
                'delete-failed' => 'Cota de taxare nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona cotele de taxare.',
                'zip-code-required' => 'Câmpul zip_code este obligatoriu când is_zip este false.',
                'zip-range-required' => 'Atât zip_from, cât și zip_to sunt obligatorii când is_zip este true.',
            ],

            'tax-category' => [
                'not-found' => 'Categoria de taxe nu a fost găsită.',
                'created' => 'Categoria de taxe a fost creată cu succes.',
                'updated' => 'Categoria de taxe a fost actualizată cu succes.',
                'deleted' => 'Categoria de taxe a fost ștearsă cu succes.',
                'code-unique' => 'Codul este deja folosit.',
                'cannot-delete-in-use' => 'Această categorie de taxe are încă cote de taxare atașate și nu poate fi ștearsă.',
                'delete-failed' => 'Categoria de taxe nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona categoriile de taxe.',
            ],

            'role' => [
                'not-found' => 'Rolul nu a fost găsit.',
                'created' => 'Rolul a fost creat cu succes.',
                'updated' => 'Rolul a fost actualizat cu succes.',
                'deleted' => 'Rolul a fost șters cu succes.',
                'permissions-required' => 'Câmpul permissions este obligatoriu când permission_type este custom.',
                'cannot-delete-in-use' => 'Acest rol este atribuit unuia sau mai multor administratori și nu poate fi șters.',
                'cannot-delete-last-role' => 'Este necesar cel puțin un rol — ultimul rol rămas nu poate fi șters.',
                'cannot-change-last-all-access' => 'Singurul rol cu acces complet nu poate fi transformat într-un rol personalizat.',
                'delete-failed' => 'Rolul nu a putut fi șters.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona rolurile.',
            ],

            'currency' => [
                'not-found' => 'Moneda nu a fost găsită.',
                'created' => 'Moneda a fost creată cu succes.',
                'updated' => 'Moneda a fost actualizată cu succes.',
                'deleted' => 'Moneda a fost ștearsă cu succes.',
                'code-required' => 'Câmpul code este obligatoriu.',
                'code-size' => 'Codul trebuie să conțină exact 3 caractere alfabetice.',
                'code-unique' => 'Codul este deja folosit.',
                'name-required' => 'Câmpul name este obligatoriu.',
                'cannot-delete-last' => 'Este necesară cel puțin o monedă — ultima monedă rămasă nu poate fi ștearsă.',
                'cannot-delete-channel-base' => 'Această monedă este moneda de bază a unuia sau mai multor canale și nu poate fi ștearsă.',
                'delete-failed' => 'Moneda nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona monedele.',

                'mass-delete-success' => 'Monedele au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
            ],

            'channel' => [
                'not-found' => 'Canalul nu a fost găsit.',

                'created' => 'Canalul a fost creat cu succes.',
                'updated' => 'Canalul a fost actualizat cu succes.',
                'deleted' => 'Canalul a fost șters cu succes.',
                'code-unique' => 'Codul este deja folosit.',
                'hostname-unique' => 'Numele de gazdă este deja folosit.',
                'default-locale-mismatch' => 'default_locale_id trebuie să apară în lista de limbi.',
                'base-currency-mismatch' => 'base_currency_id trebuie să apară în lista de monede.',
                'unknown-locale' => 'Unul sau mai multe id-uri de limbă nu există.',
                'unknown-currency' => 'Unul sau mai multe id-uri de monedă nu există.',
                'unknown-inventory-source' => 'Unul sau mai multe id-uri inventory_source nu există.',
                'unknown-root-category' => 'root_category_id nu există.',
                'cannot-delete-last' => 'Este necesar cel puțin un canal — ultimul canal rămas nu poate fi șters.',
                'cannot-delete-default' => 'Canalul implicit al aplicației nu poate fi șters.',
                'delete-failed' => 'Canalul nu a putut fi șters.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona canalele.',
            ],

            'user' => [
                'not-found' => 'Utilizatorul administrator nu a fost găsit.',
                'created' => 'Utilizatorul administrator a fost creat cu succes.',
                'updated' => 'Utilizatorul administrator a fost actualizat cu succes.',
                'deleted' => 'Utilizatorul administrator a fost șters cu succes.',
                'name-required' => 'Câmpul name este obligatoriu.',
                'email-required' => 'Câmpul email este obligatoriu.',
                'email-invalid' => 'Adresa de email trebuie să fie validă.',
                'email-unique' => 'Adresa de email este deja folosită.',
                'password-required' => 'Câmpul password este obligatoriu.',
                'password-min' => 'Parola trebuie să aibă cel puțin 6 caractere.',
                'role-required' => 'Câmpul role_id este obligatoriu.',
                'role-not-found' => 'Rolul selectat nu există.',
                'status-invalid' => 'Starea trebuie să fie 0 sau 1.',
                'cannot-delete-self' => 'Nu vă puteți șterge propriul cont de administrator.',
                'cannot-delete-last-admin' => 'Este necesar cel puțin un utilizator administrator — ultimul administrator rămas nu poate fi șters.',
                'cannot-change' => 'Câmpul :name al ultimului administrator cu acces complet nu poate fi modificat.',
                'delete-failed' => 'Utilizatorul administrator nu a putut fi șters.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona utilizatorii administratori.',
                'self-delete-password-required' => 'Câmpul password este obligatoriu pentru a vă șterge propriul cont.',
                'self-delete-incorrect-password' => 'Parola este incorectă.',
                'self-deleted' => 'Contul dumneavoastră de administrator a fost șters.',
            ],

            'data-transfer' => [
                'import' => [
                    'not-found' => 'Importul nu a fost găsit.',
                    'deleted' => 'Importul a fost șters cu succes.',
                    'cancelled' => 'Importul a fost anulat cu succes.',
                    'cannot-cancel' => 'Doar importurile în așteptare sau în curs de procesare pot fi anulate. Starea curentă: :state.',
                    'no-permission' => 'Nu aveți permisiunea de a gestiona importurile de transfer de date.',
                    'delete-failed' => 'Importul nu a putut fi șters.',
                    'created' => 'Importul a fost creat cu succes.',
                    'updated' => 'Importul a fost actualizat cu succes.',
                    'type-invalid' => 'Tipul selectat nu este valid.',
                    'action-invalid' => 'Acțiunea trebuie să fie una dintre: append, delete.',
                    'validation-strategy-invalid' => 'Strategia de validare trebuie să fie una dintre: stop-on-errors, skip-errors.',
                    'allowed-errors-invalid' => 'Numărul de erori permise trebuie să fie un număr întreg mai mare sau egal cu 0.',
                    'field-separator-required' => 'Separatorul de câmpuri este obligatoriu.',
                    'file-required' => 'Este necesar un fișier.',
                    'file-invalid-type' => 'Fișierul trebuie să fie unul dintre: csv, xls, xlsx, xml.',
                    'nothing-to-import' => 'Nu există nimic de importat.',
                    'not-valid' => 'Importul nu este valid.',
                    'setup-queue-error' => 'Conexiunea cozii este setată la sync; configurați o coadă reală pentru a procesa importurile în fundal.',
                    'file-not-found' => 'Nu este disponibil niciun fișier pentru descărcare.',
                    'error-report-not-found' => 'Nu este disponibil niciun raport de erori pentru descărcare.',
                    'sample-not-found' => 'Nu este disponibil niciun fișier exemplu pentru tipul și formatul solicitate.',
                    'sample-format-invalid' => 'Formatul exemplului trebuie să fie unul dintre: csv, xls, xlsx, xml.',
                    'images-archive-too-large' => 'Arhiva de imagini poate conține cel mult :entries fișiere și se poate dezarhiva la cel mult :size MB.',
                ],
            ],
        ],

        'cms' => [
            'page' => [
                'not-found' => 'Pagina CMS nu a fost găsită.',

                'created' => 'Pagina CMS a fost creată cu succes.',
                'url-key-required' => 'Câmpul url_key este obligatoriu.',
                'url-key-unique' => 'Valoarea url_key este deja folosită.',
                'url-key-invalid' => 'Formatul url_key nu este valid. Folosiți doar litere mici, cifre și cratime.',
                'page-title-required' => 'Câmpul page_title este obligatoriu.',
                'html-content-required' => 'Câmpul html_content este obligatoriu.',
                'channels-required' => 'Trebuie selectat cel puțin un canal.',
                'channels-invalid' => 'Unul sau mai multe canale nu sunt valide.',

                'updated' => 'Pagina CMS a fost actualizată cu succes.',

                'deleted' => 'Pagina CMS a fost ștearsă cu succes.',
                'delete-failed' => 'Pagina CMS nu a putut fi ștearsă.',

                'mass-deleted' => 'Paginile CMS au fost șterse cu succes.',
                'indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
                'indices-invalid' => 'Câmpul indices trebuie să fie un tablou de ID-uri de pagini CMS.',

                'no-permission' => 'Nu aveți permisiunea de a gestiona paginile CMS.',
            ],
        ],

        'marketing' => [
            'catalog-rule' => [
                'not-found' => 'Regula de catalog nu a fost găsită.',
                'created' => 'Regula de catalog a fost creată cu succes.',
                'updated' => 'Regula de catalog a fost actualizată cu succes.',
                'deleted' => 'Regula de catalog a fost ștearsă cu succes.',
                'delete-failed' => 'Regula de catalog nu a putut fi ștearsă.',
                'mass-delete-indices-required' => 'Nu au fost furnizate ID-uri de reguli de catalog pentru ștergerea în masă.',
                'mass-delete-success' => 'Regulile de catalog selectate au fost șterse cu succes.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona regulile de catalog.',
            ],

            'campaign' => [
                'not-found' => 'Campania nu a fost găsită.',
                'created' => 'Campania a fost creată cu succes.',
                'updated' => 'Campania a fost actualizată cu succes.',
                'deleted' => 'Campania a fost ștearsă cu succes.',
                'delete-failed' => 'Campania nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona campaniile.',

                'send' => [
                    'id-required' => 'Id-ul campaniei este obligatoriu.',
                    'inactive' => 'O campanie inactivă nu poate fi trimisă. Activați-o mai întâi.',
                    'queued' => 'Campania a fost pusă în coadă pentru :count destinatar(i).',
                ],
            ],

            'sitemap' => [
                'not-found' => 'Harta site-ului nu a fost găsită.',
                'created' => 'Harta site-ului a fost creată cu succes.',
                'updated' => 'Harta site-ului a fost actualizată cu succes.',
                'deleted' => 'Harta site-ului a fost ștearsă cu succes.',
                'delete-failed' => 'Harta site-ului nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona hărțile site-ului.',

                'generate' => [
                    'id-required' => 'Id-ul hărții site-ului este obligatoriu.',
                    'no-channels' => 'Această hartă a site-ului nu acoperă niciun canal, deci nu există nimic de generat. Atribuiți-i mai întâi cel puțin un canal.',
                    'success' => 'Harta site-ului a fost regenerată cu succes.',
                    'failed' => 'Generarea hărții site-ului a eșuat: :message',
                ],
            ],

            'cart-rule' => [
                'not-found' => 'Regula de coș nu a fost găsită.',
                'id-required' => 'Este necesar un id de regulă de coș.',
                'copy-of' => 'Copie a :value',
                'copied' => 'Regula de coș a fost copiată cu succes.',
                'created' => 'Regula de coș a fost creată cu succes.',
                'updated' => 'Regula de coș a fost actualizată cu succes.',
                'deleted' => 'Regula de coș a fost ștearsă cu succes.',
                'delete-failed' => 'Regula de coș nu a putut fi ștearsă.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona regulile de coș.',
                'mass-delete-success' => 'Regulile de coș au fost șterse cu succes.',
                'mass-delete-indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid.',
                'action-type-invalid' => 'action_type trebuie să fie unul dintre: by_percent, by_fixed, cart_fixed, buy_x_get_y.',
                'coupon-code-required' => 'Un coupon_code este obligatoriu când coupon_type=1 și use_auto_generation=0.',
                'coupon-code-unique' => 'Acest cod de cupon este deja folosit.',
            ],

            'template' => [
                'campaign-associated' => 'Acest șablon de email este folosit de o campanie, deci nu poate fi șters. Eliminați-l mai întâi din campanie.',
                'not-found' => 'Șablonul de email nu a fost găsit.',
                'created' => 'Șablonul de email a fost creat cu succes.',
                'updated' => 'Șablonul de email a fost actualizat cu succes.',
                'deleted' => 'Șablonul de email a fost șters cu succes.',
                'delete-failed' => 'Șablonul de email nu a putut fi șters.',
                'status-invalid' => 'Starea trebuie să fie una dintre: active, inactive, draft.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona șabloanele de email.',
            ],

            'event' => [
                'campaign-associated' => 'Acest eveniment este folosit de o campanie, deci nu poate fi șters. Eliminați-l mai întâi din campanie.',
                'not-found' => 'Evenimentul de marketing nu a fost găsit.',
                'created' => 'Evenimentul de marketing a fost creat cu succes.',
                'updated' => 'Evenimentul de marketing a fost actualizat cu succes.',
                'deleted' => 'Evenimentul de marketing a fost șters cu succes.',
                'delete-failed' => 'Evenimentul de marketing nu a putut fi șters.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona evenimentele de marketing.',
            ],

            'search-synonym' => [
                'not-found' => 'Sinonimul de căutare nu a fost găsit.',
                'created' => 'Sinonimul de căutare a fost creat cu succes.',
                'updated' => 'Sinonimul de căutare a fost actualizat cu succes.',
                'deleted' => 'Sinonimul de căutare a fost șters cu succes.',
                'mass-deleted' => 'Sinonimele de căutare au fost șterse cu succes.',
                'delete-failed' => 'Sinonimul de căutare nu a putut fi șters.',
                'indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid de ID-uri de sinonime de căutare.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona sinonimele de căutare.',
            ],

            'url-rewrite' => [
                'not-found' => 'Rescrierea URL nu a fost găsită.',
                'created' => 'Rescrierea URL a fost creată cu succes.',
                'updated' => 'Rescrierea URL a fost actualizată cu succes.',
                'deleted' => 'Rescrierea URL a fost ștearsă cu succes.',
                'delete-failed' => 'Rescrierea URL nu a putut fi ștearsă.',
                'mass-deleted' => 'Rescrierile URL au fost șterse cu succes.',
                'indices-required' => 'Este necesar cel puțin un id de rescriere URL.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona rescrierile URL.',
            ],

            'cart-rule-coupon' => [
                'cart-rule-not-found' => 'Regula de coș nu a fost găsită.',
                'not-found' => 'Cuponul nu a fost găsit.',
                'code-taken' => 'Există deja un cupon cu acest cod.',
                'format-invalid' => 'Formatul trebuie să fie unul dintre: alphabetic, alphanumeric, numeric.',
                'indices-required' => 'Câmpul indices este obligatoriu și trebuie să fie un tablou nevid de ID-uri de cupoane.',
                'created' => 'Cuponul a fost creat cu succes.',
                'generated' => 'Au fost generate cu succes :count cupon(ul/oane).',
                'deleted' => 'Cuponul a fost șters cu succes.',
                'mass-deleted' => 'Au fost șterse cu succes :count cupon(ul/oane).',
                'no-permission' => 'Nu aveți permisiunea de a gestiona cupoanele regulilor de coș.',
            ],

            'subscriber' => [
                'not-found' => 'Abonatul la newsletter nu a fost găsit.',
                'updated' => 'Abonamentul a fost actualizat cu succes.',
                'deleted' => 'Abonamentul a fost șters cu succes.',
                'is-subscribed-required' => 'Câmpul is_subscribed este obligatoriu.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona abonații la newsletter.',
            ],

            'search-term' => [
                'not-found' => 'Termenul de căutare nu a fost găsit.',
                'updated' => 'Termenul de căutare a fost actualizat cu succes.',
                'deleted' => 'Termenul de căutare a fost șters cu succes.',
                'mass-deleted' => 'Termenii de căutare au fost șterși cu succes.',
                'term-required' => 'Câmpul term este obligatoriu.',
                'redirect-url-invalid' => 'redirect_url trebuie să fie un URL valid.',
                'indices-required' => 'Trebuie furnizat cel puțin un ID în indices.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona termenii de căutare.',
            ],
        ],

        'customer-api-sessions' => [
            'menu' => [
                'title' => 'Sesiuni API',
            ],

            'acl' => [
                'title' => 'Sesiuni API',
                'delete' => 'Revocă',
            ],

            'index' => [
                'title' => 'Sesiuni API ale clienților',
                'info' => 'Clienți autentificați în API-ul magazinului din aplicații web, mobile, POS sau desktop. Revocarea unei sesiuni deconectează imediat acel dispozitiv.',
            ],

            'fields' => [
                'customer' => 'Client',
                'email' => 'E-mail',
                'channel' => 'Canal',
            ],

            'datagrid' => [
                'revoke-all' => 'Revocă toate sesiunile clientului',
            ],

            'card' => [
                'title' => 'Sesiuni API (:count)',
                'empty' => 'Acest client nu are sesiuni API active.',
            ],

            'errors' => [
                'no-permission' => 'Nu aveți permisiunea de a gestiona sesiunile API ale clienților.',
            ],
        ],

        'customer-auth' => [
            'configuration' => [
                'title' => 'Autentificarea clienților',
                'info' => 'Durata tokenurilor, limitele și regulile de sesiune pentru autentificările clienților magazinului.',

                'tokens' => [
                    'title' => 'Durata tokenurilor',
                    'info' => 'Cât timp rămân valide tokenurile de acces, tokenurile de reîmprospătare și sesiunile. Modificările se aplică tokenurilor emise ulterior.',
                    'access-token-ttl' => 'Durata tokenului de acces (minute)',
                    'access-token-ttl-info' => 'Între 5 și 60 de minute. Implicit 15.',
                    'refresh-token-ttl' => 'Durata tokenului de reîmprospătare (zile)',
                    'refresh-token-ttl-info' => 'Între 1 și 90 de zile. Implicit 30.',
                    'session-lifetime' => 'Durata maximă a sesiunii (zile)',
                    'session-lifetime-info' => 'Între 1 și 365 de zile. Implicit 90. După aceea clientul trebuie să se autentifice din nou, indiferent de câte ori a fost reîmprospătată sesiunea.',
                    'max-sessions' => 'Numărul maxim de sesiuni active per client',
                    'max-sessions-info' => 'Când limita este atinsă, cea mai veche sesiune este încheiată. Între 0 și 100. 0 înseamnă fără limită.',
                ],

                'rate-limits' => [
                    'title' => 'Limite de cereri',
                    'info' => 'Numărul maxim de cereri API ale magazinului pe minut pentru fiecare client autentificat.',
                    'requests-per-minute' => 'Cereri pe minut per client autentificat',
                    'requests-per-minute-info' => 'Între 1 și 100000. Implicit 120.',
                ],

                'login-protection' => [
                    'title' => 'Protecția autentificării',
                    'info' => 'Câte autentificări eșuate și reîmprospătări de token sunt permise înainte ca clientul să aștepte.',
                    'login-max-attempts' => 'Autentificări eșuate înainte de blocare',
                    'login-max-attempts-info' => 'Per e-mail și adresă IP. Între 3 și 20. Implicit 5.',
                    'login-lockout-seconds' => 'Blocarea autentificării (secunde)',
                    'login-lockout-seconds-info' => 'Între 60 și 3600. Implicit 60.',
                    'refresh-requests-per-minute' => 'Reîmprospătări de token pe minut per sesiune',
                    'refresh-requests-per-minute-info' => 'Între 1 și 60. Implicit 10.',
                ],

                'security' => [
                    'title' => 'Securitate',
                    'info' => 'Ce încheie celelalte sesiuni ale unui client.',
                    'revoke-sessions-on-password-change' => 'Revocă sesiunile la schimbarea parolei',
                ],

                'retention' => [
                    'title' => 'Păstrarea datelor',
                    'info' => 'Cât timp sunt păstrate sesiunile încheiate ale clienților.',
                    'session-prune-days' => 'Păstrează sesiunile încheiate (zile)',
                    'session-prune-days-info' => 'Sesiunile revocate sau expirate sunt șterse după acest număr de zile. Între 1 și 365. Implicit 30.',
                ],
            ],
        ],

        'auth' => [
            'configuration' => [
                'title' => 'Autentificare administrator',
                'info' => 'Durata tokenurilor, limite de cereri și reguli de securitate pentru autentificările în API-ul de administrare și tokenurile API.',

                'tokens' => [
                    'title' => 'Durata tokenurilor',
                    'info' => 'Cât timp rămân valide tokenurile de acces, tokenurile de reîmprospătare și sesiunile. Modificările se aplică tokenurilor emise ulterior.',
                    'access-token-ttl' => 'Durata tokenului de acces (minute)',
                    'access-token-ttl-info' => 'Între 5 și 60 de minute. Implicit 15.',
                    'refresh-token-ttl' => 'Durata tokenului de reîmprospătare (zile)',
                    'refresh-token-ttl-info' => 'Între 1 și 90 de zile. Implicit 30.',
                    'session-lifetime' => 'Durata maximă a sesiunii (zile)',
                    'session-lifetime-info' => 'Între 1 și 365 de zile. Implicit 90. După aceea administratorul trebuie să se autentifice din nou, indiferent de câte ori a fost reîmprospătată sesiunea.',
                ],

                'rate-limits' => [
                    'title' => 'Limite de cereri',
                    'info' => 'Numărul maxim de cereri către API-ul de administrare pe minut.',
                    'session-requests-per-minute' => 'Cereri pe minut per administrator autentificat',
                    'api-token-requests-per-minute' => 'Cereri pe minut per token API',
                    'session-requests-per-minute-info' => 'Între 1 și 100000. Implicit 60.',
                    'api-token-requests-per-minute-info' => 'Între 1 și 100000. Implicit 60.',
                    'unauthenticated-requests-per-minute' => 'Cereri pe minut fără token, per adresă IP',
                    'unauthenticated-requests-per-minute-info' => 'Între 10 și 1000. Implicit 60. Include cererile de autentificare, doi factori, reîmprospătare și parolă.',
                ],

                'security' => [
                    'title' => 'Securitate',
                    'info' => 'Reguli de revocare, expirarea tokenurilor API și legarea de domeniu.',
                    'revoke-sessions-on-password-change' => 'Revocă sesiunile la schimbarea parolei',
                    'revoke-api-tokens-on-password-change' => 'Revocă tokenurile API la schimbarea parolei',
                    'allow-non-expiring-api-tokens' => 'Permite tokenuri API fără expirare',
                    'domain-binding-mode' => 'Mod de legare de domeniu',
                    'domain-binding-mode-info' => 'DNS verifică dacă cererea vine de la o adresă IP la care se rezolvă domeniul tokenului. Origin verifică antetul Origin sau Referer și este potrivit doar pentru browsere.',
                    'domain-binding-dns' => 'DNS (adresa IP a clientului)',
                    'domain-binding-origin' => 'Antetul Origin',
                ],

                'login-protection' => [
                    'title' => 'Protecția autentificării',
                    'info' => 'Câte autentificări eșuate, coduri în doi factori greșite și cereri de parolă sunt permise înainte ca clientul să aștepte.',
                    'login-max-attempts' => 'Autentificări eșuate înainte de blocare',
                    'login-max-attempts-info' => 'Per e-mail și adresă IP. Între 3 și 20. Implicit 5.',
                    'login-lockout-seconds' => 'Blocarea autentificării (secunde)',
                    'login-lockout-seconds-info' => 'Între 60 și 3600. Implicit 60.',
                    'two-factor-challenge-lifetime' => 'Durata provocării în doi factori (minute)',
                    'two-factor-challenge-lifetime-info' => 'Între 1 și 15. Implicit 5.',
                    'two-factor-max-failures' => 'Coduri în doi factori greșite pe minut',
                    'two-factor-max-failures-info' => 'Per administrator, în toate provocările. Între 3 și 20. Implicit 5.',
                    'password-requests-per-minute' => 'Cereri de parolă pe minut',
                    'password-requests-per-minute-info' => 'Cereri de parolă uitată și resetare per adresă IP. Între 1 și 20. Implicit 5.',
                ],

                'retention' => [
                    'title' => 'Păstrarea datelor',
                    'info' => 'Cât timp sunt păstrate sesiunile încheiate și istoricul de audit al API-ului.',
                    'session-prune-days' => 'Păstrează sesiunile încheiate (zile)',
                    'session-prune-days-info' => 'Sesiunile revocate sau expirate sunt șterse după acest număr de zile. Între 1 și 365. Implicit 30.',
                    'audit-retention-days' => 'Păstrează istoricul de audit al API-ului (zile)',
                    'audit-retention-days-info' => 'Intrările mai vechi sunt șterse zilnic. Între 0 și 3650. Gol sau 0 le păstrează pentru totdeauna.',
                ],
            ],

            'errors' => [
                'unauthenticated' => 'Nu sunteți autentificat.',
                'access-token-expired' => 'Tokenul de acces a expirat. Reîmprospătează-l pentru a continua.',
                'api-token-expired' => 'Tokenul API a expirat.',
                'refresh-token-invalid' => 'Tokenul de reîmprospătare este invalid sau a expirat. Autentifică-te din nou.',
                'api-token-revoked' => 'Tokenul API a fost revocat.',
                'api-token-domain-mismatch' => 'Tokenul API nu poate fi folosit de pe acest domeniu.',
                'access-token-required' => 'Această acțiune necesită tokenul de acces al unei sesiuni de autentificare; tokenurile API nu o pot folosi.',
                'two-factor-required' => 'Introduceți codul de 6 cifre din aplicația de autentificare sau unul dintre codurile de rezervă pentru a finaliza conectarea.',
                'too-many-login-attempts' => 'Prea multe încercări de autentificare. Încercați din nou peste :seconds secunde.',
                'two-factor-challenge-invalid' => 'Verificarea în doi pași nu este validă sau a expirat. Vă rugăm să vă conectați din nou.',
                'two-factor-attempts-exceeded' => 'Prea multe coduri greșite. Vă rugăm să vă conectați din nou.',
                'password-reset-token-invalid' => 'Acest token de resetare a parolei nu este valid sau a expirat.',
                'too-many-password-requests' => 'Prea multe solicitări de parolă. Vă rugăm să încercați din nou peste :seconds secunde.',
                'rate-limit-exceeded' => 'Prea multe încercări.',
                'no-permission' => 'Nu aveți permisiunea de a gestiona sesiunile API ale administratorilor.',
            ],

            'sessions' => [
                'logged-out' => 'Ați fost deconectat.',
                'logged-out-all' => 'Ați fost deconectat din toate sesiunile.',
                'not-found' => 'Sesiunea nu a fost găsită.',
                'revoked' => 'Sesiunea a fost revocată.',
                'revoked-for-admin' => 'Sesiuni revocate: :count.',
            ],

            'password' => [
                'reset' => 'Parola a fost resetată. Vă rugăm să vă conectați din nou.',
            ],
        ],

        'settings-api' => [
            'title' => 'API',
        ],

        'api-tokens' => [
            'menu' => [
                'title' => 'Tokenuri API',
            ],

            'acl' => [
                'title' => 'Tokenuri API',
                'create' => 'Creează',
                'delete' => 'Revocă',
                'manage-others' => 'Gestionează tokenurile altor administratori',
            ],

            'index' => [
                'title' => 'Tokenuri API',
                'info' => 'Integrările de server, precum un ERP, PIM, depozit sau sistem de contabilitate, se autentifică cu tokenuri API. Fiecare token acționează ca un administrator, cu permisiunile rolului său, și funcționează doar de pe domeniul de care este legat.',
                'create-btn' => 'Creează token API',
            ],

            'create' => [
                'title' => 'Creează token API',
                'back-btn' => 'Înapoi',
                'save-btn' => 'Creează tokenul',
                'general' => 'General',
                'expiry' => 'Expirare',
                'admin-info' => 'Tokenul acționează ca acest administrator și are exact permisiunile rolului său.',
                'domain-info' => 'Gazda de pe care apelează integrarea, de exemplu erp.example.com. Un URL este redus la gazda sa. Adresele IP și caracterele wildcard nu sunt acceptate, iar domeniul nu poate fi schimbat ulterior.',
                'expires-on-date' => 'Expiră la o dată',
                'never-expires' => 'Nu expiră niciodată',
                'no-expiry-warning' => 'Un token fără expirare funcționează până este revocat. Păstrați-l într-un seif de secrete și revocați-l imediat ce nu mai este necesar.',
                'no-expiry-confirm' => 'Înțeleg că acest token nu expiră niciodată.',
                'no-admins' => 'Nu există niciun administrator pentru care puteți crea un token API.',
            ],

            'view' => [
                'title' => 'Token API',
                'back-btn' => 'Înapoi',
                'save-btn' => 'Salvează',
                'revoke-btn' => 'Revocă',
                'details' => 'Detalii',
                'usage' => 'Utilizare',
                'token-once-title' => 'Copiați acum tokenul API',
                'token-once-info' => 'Este singura dată când tokenul este afișat. Păstrați-l într-un seif de secrete; dacă se pierde, revocați-l și creați unul nou.',
                'copy-btn' => 'Copiază',
                'copied' => 'Tokenul a fost copiat.',
                'usage-info' => 'Trimiteți-l ca token Bearer în antetul Authorization al cererilor REST și GraphQL.',
                'not-yet' => 'Încă nu',
                'revoke-confirm' => 'Revocați acest token API? Integrarea care îl folosește nu mai funcționează imediat.',
            ],

            'fields' => [
                'id' => 'ID',
                'name' => 'Nume',
                'admin' => 'Administrator',
                'token' => 'Token',
                'domain' => 'Domeniu',
                'expiry' => 'Expirare',
                'expires-at' => 'Expiră la',
                'no-expiry-confirmation' => 'Confirmare fără expirare',
                'status' => 'Stare',
                'created-by' => 'Creat de',
                'created-at' => 'Creat la',
                'last-used-at' => 'Ultima utilizare la',
                'last-ip-address' => 'Ultima adresă IP',
                'last-user-agent' => 'Ultimul user agent',
                'last-channel' => 'Ultimul canal',
                'resolved-ips' => 'Adrese IP rezolvate',
                'resolved-at' => 'Rezolvat la',
                'domain-mismatches' => 'Cereri de pe alte domenii',
                'last-domain-mismatch-at' => 'Ultima cerere de pe alt domeniu',
                'revoked-at' => 'Revocat la',
                'revoked-by' => 'Revocat de',
            ],

            'datagrid' => [
                'never' => 'Niciodată',
                'console' => 'Comandă din consolă',
                'view' => 'Vizualizează',
                'revoke' => 'Revocă',
            ],

            'status' => [
                'active' => 'Activ',
                'expired' => 'Expirat',
                'revoked' => 'Revocat',
            ],

            'channels' => [
                'rest' => 'REST',
                'graphql' => 'GraphQL',
            ],

            'messages' => [
                'created' => 'Tokenul API a fost creat.',
                'updated' => 'Tokenul API a fost actualizat.',
                'revoked' => 'Tokenul API a fost revocat.',
            ],

            'errors' => [
                'no-permission' => 'Nu aveți permisiunea de a gestiona tokenuri API.',
                'not-found' => 'Tokenul API nu a fost găsit.',
                'cannot-create-for-admin' => 'Nu puteți crea un token API pentru acest administrator: rolul său are permisiuni pe care al dumneavoastră nu le are sau nu puteți gestiona tokenurile altor administratori.',
                'cannot-manage' => 'Nu puteți gestiona acest token API.',
                'already-revoked' => 'Tokenul API este deja revocat.',
                'invalid-name' => 'Numele este obligatoriu și poate avea cel mult 100 de caractere.',
                'invalid-domain' => 'Introduceți un nume de domeniu precum erp.example.com. Adresele IP și caracterele wildcard nu sunt acceptate.',
                'expiry-required' => 'Tokenurile API trebuie să aibă o dată de expirare.',
                'expiry-in-past' => 'Data de expirare trebuie să fie în viitor.',
            ],
        ],

        'api-sessions' => [
            'menu' => [
                'title' => 'Sesiuni API',
            ],

            'acl' => [
                'title' => 'Sesiuni API',
                'delete' => 'Revocă',
            ],

            'index' => [
                'title' => 'Sesiuni API',
                'info' => 'Administratori conectați la API-ul de administrare din aplicații web, mobile, POS sau desktop. Revocarea unei sesiuni deconectează imediat acel dispozitiv.',
            ],

            'fields' => [
                'id' => 'ID',
                'admin' => 'Administrator',
                'device' => 'Dispozitiv',
                'client-type' => 'Tip client',
                'ip-address' => 'IP de autentificare',
                'user-agent' => 'User agent de autentificare',
                'last-ip-address' => 'Ultima adresă IP',
                'last-user-agent' => 'Ultimul user agent',
                'last-used-at' => 'Ultima utilizare la',
                'last-channel' => 'Ultimul canal',
                'refresh-expires-at' => 'Reîmprospătarea expiră la',
                'expires-at' => 'Expiră la',
                'status' => 'Stare',
                'created-at' => 'Conectat la',
            ],

            'datagrid' => [
                'revoke' => 'Revocă',
                'revoke-all' => 'Revocă toate sesiunile acestui administrator',
            ],

            'client-types' => [
                'web' => 'Web',
                'mobile' => 'Mobil',
                'pos' => 'POS',
                'desktop' => 'Desktop',
                'other' => 'Altul',
            ],

            'errors' => [
                'not-active' => 'Această sesiune este deja revocată sau expirată.',
            ],
        ],

        'api-audit' => [
            'menu' => [
                'title' => 'Audit API',
            ],

            'acl' => [
                'title' => 'Istoricul modificărilor API',
                'delete' => 'Ștergere istoric',
            ],

            'index' => [
                'title' => 'Istoricul modificărilor API',
                'info' => 'Fiecare creare, actualizare și ștergere efectuată prin API-ul de administrare, cu cine a făcut-o, ce token a folosit și ce s-a modificat.',
                'cleanup-btn' => 'Șterge jurnalele mai vechi',
                'cleanup-days' => 'Șterge jurnalele mai vechi de acest număr de zile',
                'cleanup-confirm' => 'Ștergeți tot istoricul mai vechi decât numărul de zile indicat? Această acțiune nu poate fi anulată.',
            ],

            'view' => [
                'title' => 'Modificare',
                'back-btn' => 'Înapoi',
                'admin' => 'Administrator',
                'token' => 'Token',
                'action' => 'Acțiune',
                'resource' => 'Resursă',
                'method' => 'Metodă',
                'ip' => 'Adresă IP',
                'date' => 'Dată',
                'version' => 'Versiune',
                'url' => 'Endpoint',
                'request-details' => 'Detaliile cererii',
                'changes' => 'Modificări',
                'field' => 'Câmp',
                'old' => 'Valoare veche',
                'new' => 'Valoare nouă',
                'no-field-changes' => 'Nu au fost înregistrate modificări la nivel de câmp pentru această intrare.',
                'same-request' => 'Alte modificări din aceeași cerere',
                'version-chain' => 'Istoricul versiunilor acestei înregistrări',
            ],

            'datagrid' => [
                'id' => 'ID',
                'date' => 'Dată',
                'admin' => 'Administrator',
                'token' => 'Token',
                'token-kind' => 'Tipul tokenului',
                'channel' => 'Canal',
                'operation' => 'Operațiune',
                'resource' => 'Resursă',
                'method' => 'Metodă',
                'ip' => 'IP',
                'view' => 'Vizualizare',
                'delete' => 'Ștergere',
            ],

            'events' => [
                'created' => 'Creat',
                'updated' => 'Actualizat',
                'deleted' => 'Șters',
            ],

            'token-kinds' => [
                'session' => 'Sesiune de autentificare',
                'api-token' => 'Token API',
                'integration' => 'Token de integrare (eliminat)',
                'customer-session' => 'Sesiune de autentificare a clientului',
            ],

            'channels' => [
                'rest' => 'REST',
                'graphql' => 'GraphQL',
                'panel' => 'Panou de administrare',
                'cli' => 'Comandă din consolă',
            ],

            'deleted' => ':count înregistrare(ări) de istoric ștearsă(e).',
            'cleanup-input-required' => 'Furnizați un număr de zile sau o dată pentru curățare.',
        ],

        'api-configuration' => [
            'title' => 'API',
            'info' => 'Setări pentru API-ul Bagisto și modulele sale de administrare.',
        ],
    ],
];
