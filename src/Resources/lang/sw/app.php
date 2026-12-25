<?php

return [

    'graphql' => [
        'headers' => [
            'unknown-channel' => 'Chaneli ":code" iliyo kwenye kichwa cha X-Channel haipo.',
            'storefront-key-required' => 'Kichwa cha X-STOREFRONT-KEY kinahitajika',
            'storefront-key-invalid' => 'Ufunguo wa duka si sahihi',
            'storefront-key-rate-limited' => 'Kikomo cha maombi kimezidishwa. Tafadhali jaribu tena baada ya sekunde :seconds',
            'api-key-header-required' => 'Kichwa cha :header kinahitajika',
            'api-key-header-required-for-operation' => 'Kichwa cha :header kinahitajika kwa operesheni hii',
            'api-key-invalid-or-inactive' => 'Ufunguo wa API wa :type si sahihi au haujawashwa',
            'api-key-ip-not-allowed' => 'Anwani ya IP hairuhusiwi kwa ufunguo huu',
            'api-key-invalid' => 'Ufunguo wa API si sahihi',
            'api-key-unverifiable' => 'Ufunguo wa API haukuweza kuthibitishwa. Tafadhali jaribu tena.',
            'api-key-rate-limit-exceeded' => 'Kikomo cha maombi kimezidishwa',
        ],

        'cart' => [
            'authentication-required' => 'Tokeni ya uthibitishaji inahitajika',
            'invalid-token' => 'Tokeni ya uthibitishaji si sahihi au muda wake umeisha',
            'unauthorized-access' => 'Huruhusiwi kufikia kikapu',
            'merge-requires-auth' => 'Kuunganisha kikapu cha mgeni kunahitaji uthibitishaji',
            'unknown-operation' => 'Operesheni ya kikapu isiyojulikana',

            'cart-not-found' => 'Kikapu hakijapatikana',
            'guest-cart-not-found' => 'Kikapu cha mgeni hakijapatikana',
            'product-not-found' => 'Bidhaa haijapatikana',

            'product-id-quantity-required' => 'ID ya bidhaa na idadi vinahitajika',
            'cart-item-id-quantity-required' => 'ID ya kitu cha kikapu na idadi vinahitajika',

            'file-token-invalid' => 'Rejeleo la faili iliyopakiwa si sahihi au muda wake umeisha. Pakia faili tena.',
            'file-token-forbidden' => 'Faili hii iliyopakiwa si ya kikapu chako.',
            'customizable-option-required' => 'Chaguo linaloweza kubinafsishwa ":label" linahitajika.',
            'customizable-file-option-invalid' => 'Chaguo lililochaguliwa si chaguo la faili kwa bidhaa hii.',
            'customizable-file-invalid' => 'Faili haipo, ina kiendelezi kisichoungwa mkono, au ni kubwa mno.',
            'cart-item-id-required' => 'ID ya kitu cha kikapu inahitajika',
            'item-ids-required' => 'Safu ya ID za vitu inahitajika',

            'event-booking-quantity-not-changeable' => 'Idadi ya bidhaa ya uhifadhi wa tukio haiwezi kubadilishwa. Idadi huamuliwa na uchaguzi wa tiketi.',
            'appointment-booking-quantity-not-changeable' => 'Idadi ya bidhaa ya uhifadhi wa miadi haiwezi kubadilishwa.',
            'coupon-code-required' => 'Msimbo wa kuponi unahitajika',
            'address-data-required' => 'Nchi, jimbo, na msimbo wa posta vinahitajika',
            'grouped-qty-required' => 'Bidhaa ya kikundi inahitaji idadi zilizochaguliwa. Tuma groupedQty kama mfuatano wa JSON, k.m. {"101":2,"102":1}.',
            'grouped-qty-must-include-all' => 'Bidhaa ya kikundi inahitaji idadi kwa bidhaa zote zinazohusiana. ID zinazokosekana: :ids.',
            'grouped-qty-invalid-associated' => 'Idadi za bidhaa ya kikundi zina ID batili za bidhaa zinazohusiana: :ids.',
            'grouped-qty-invalid-quantity' => 'Idadi si sahihi imetolewa kwa bidhaa inayohusiana yenye ID :id. Idadi lazima iwe nambari kamili isiyo hasi.',
            'bundle-qty-not-changeable' => 'Idadi ya chaguo la kifurushi ":option" haiwezi kubadilishwa. Idadi inayoruhusiwa ni :qty.',

            'add-product-failed' => 'Imeshindwa kuongeza bidhaa kwenye kikapu',
            'update-item-failed' => 'Imeshindwa kusasisha kitu cha kikapu',
            'remove-item-failed' => 'Imeshindwa kuondoa kitu kwenye kikapu',
            'remove-coupon-failed' => 'Imeshindwa kuondoa kuponi',
            'coupon-applied' => 'Kuponi imetumika kwa mafanikio',
            'coupon-removed' => 'Kuponi imeondolewa kwa mafanikio',
            'move-to-wishlist-failed' => 'Imeshindwa kuhamisha kitu kwenye orodha ya matamanio',
            'estimate-shipping-failed' => 'Imeshindwa kukadiria usafirishaji',

            'product-added-successfully' => 'Bidhaa imeongezwa kwenye kikapu kwa mafanikio',
            'cart-item-updated-successfully' => 'Kitu cha kikapu kimesasishwa kwa mafanikio',
            'guest-cart-merged' => 'Kikapu cha mgeni kimeunganishwa kwa mafanikio',
            'using-authenticated-cart' => 'Inatumia kikapu cha mteja aliyethibitishwa',
            'cart-item-not-found' => 'Kitu cha kikapu hakijapatikana',
            'new-guest-cart-created' => 'Kikapu kipya cha mgeni kimeundwa chenye tokeni ya kipekee ya kipindi',
            'select-items-to-remove' => 'Tafadhali chagua vitu vya kuondoa',
            'select-items-to-move-wishlist' => 'Tafadhali chagua vitu vya kuhamisha kwenye orodha ya matamanio',
            'invalid-or-expired-token' => 'Tokeni ya kikapu si sahihi au muda wake umeisha. Tafadhali unda kikapu kipya.',
            'invalid-token-of-login-user' => 'Tokeni ya mtumiaji aliyeingia si sahihi.',
            'booking-note-required' => 'booking.note inahitajika kwa uhifadhi wa meza.',
            'booking-date-required' => 'booking.date inahitajika wakati booking.slot ni muda wa kuanzia na kuisha ulioumbizwa.',
            'booking-qty-required' => 'booking.qty inahitajika kwa uhifadhi wa tukio.',
            'booking-ticket-qty-invalid' => 'Idadi ya tiketi za tukio lazima iwe nambari isiyo hasi.',
            'booking-ticket-required' => 'Chagua angalau idadi moja ya tiketi kwa uhifadhi wa tukio.',
            'booking-slot-unavailable' => 'Nafasi iliyochaguliwa haipatikani kwa tarehe iliyotolewa.',
            'invalid-quantity' => 'Idadi lazima iwe angalau 1',
            'product-id-required' => 'ID ya bidhaa inahitajika',
            'shipping-address-required' => 'Nchi na msimbo wa posta vinahitajika ili kukadiria usafirishaji',
        ],

        'token-verification' => [
            'invalid-operation' => 'Operesheni si sahihi',
            'invalid-input-data' => 'Data iliyoingizwa si sahihi',
            'token-required' => 'Tokeni inahitajika',
            'invalid-token-format' => 'Muundo wa tokeni si sahihi',
            'token-not-found-or-expired' => 'Tokeni haijapatikana au muda wake umeisha',
            'customer-not-found' => 'Mteja hajapatikana',
            'customer-account-suspended' => 'Akaunti ya mteja imesimamishwa',
            'error-verifying-token' => 'Hitilafu wakati wa kuthibitisha tokeni',
            'token-is-valid' => 'Tokeni ni sahihi',
            'unauthenticated' => 'Hujathibitishwa. Tafadhali ingia ili kutekeleza kitendo hiki',
        ],

        'forgot-password' => [
            'invalid-operation' => 'Operesheni si sahihi',
            'invalid-input-data' => 'Data iliyoingizwa si sahihi',
            'email-required' => 'Barua pepe inahitajika',
            'reset-link-sent' => 'Kiungo cha kuweka upya kimetumwa kwa mafanikio kwenye barua pepe yako',
        ],

        'reset-password' => [
            'failed' => 'Nenosiri halikuweza kuwekwa upya. Tafadhali jaribu tena.',
        ],

        'rate-limit' => [
            'too-many-attempts' => 'Majaribio mengi mno. Tafadhali jaribu tena baada ya sekunde :seconds.',
        ],

        'logout' => [
            'invalid-operation' => 'Operesheni si sahihi',
            'invalid-input-data' => 'Data iliyoingizwa si sahihi',
            'token-required' => 'Tokeni inahitajika',
            'invalid-token-format' => 'Muundo wa tokeni si sahihi',
            'logged-out-successfully' => 'Umeondoka kwa mafanikio',
            'token-not-found-or-expired' => 'Tokeni haijapatikana au tayari muda wake umeisha',
            'error-during-logout' => 'Hitilafu wakati wa kuondoka',
            'unauthenticated' => 'Hujathibitishwa. Tafadhali ingia ili kutekeleza kitendo hiki',
        ],

        'address' => [
            'deleted-successfully' => 'Anwani imefutwa kwa mafanikio',
            'authentication-required' => 'Tokeni ya uthibitishaji inahitajika',
            'invalid-token' => 'Tokeni si sahihi au muda wake umeisha',
            'unknown-operation' => 'Operesheni isiyojulikana',
            'address-id-required' => 'ID ya anwani inahitajika',
            'address-not-found' => 'Anwani haijapatikana au si ya mteja huyu',
            'retrieved' => 'Anwani zimepatikana kwa mafanikio',
            'fetch-failed' => 'Imeshindwa kupata anwani:',
            'field-required' => 'Sehemu ya :field inahitajika',
        ],

        'customer-profile' => [
            'authentication-required' => 'Tokeni ya uthibitishaji inahitajika. Tafadhali toa tokeni katika ingizo la hoja',
            'invalid-token' => 'Tokeni si sahihi au muda wake umeisha',
            'profile-updated' => 'Wasifu wa mteja umesasishwa kwa mafanikio',
        ],

        'customer' => [
            'password-mismatch' => 'Nenosiri na uthibitisho wa nenosiri havilingani',
            'confirm-password-required' => 'Uthibitisho wa nenosiri unahitajika wakati wa kubadilisha nenosiri',
            'current-password-required' => 'Nenosiri la sasa linahitajika ili kubadilisha nenosiri lako',
            'current-password-incorrect' => 'Nenosiri la sasa uliloingiza si sahihi',
            'verify-email-to-login' => 'Akaunti yako imeundwa. Tafadhali thibitisha anwani yako ya barua pepe ili uingie.',
            'delete-password-required' => 'Nenosiri lako linahitajika ili kufuta akaunti yako',
            'delete-password-incorrect' => 'Nenosiri uliloingiza si sahihi',
            'delete-has-active-orders' => 'Akaunti yako haiwezi kufutwa ukiwa na oda zinazosubiri au zinazochakatwa',
            'delete-success' => 'Akaunti yako imefutwa kwa mafanikio.',
            'unauthenticated' => 'Hujathibitishwa. Tafadhali ingia ili kutekeleza kitendo hiki',
            'id-required' => 'ID ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/admin/customers/1" au ID ya nambari',
            'not-found' => 'Mteja hajapatikana',
            'phone-special-chars-not-allowed' => 'Namba ya simu inaweza kuwa na tarakimu pekee. Herufi maalum haziruhusiwi',
            'email-already-taken' => 'Anwani hii ya barua pepe tayari imesajiliwa kwenye akaunti nyingine',
            'invalid-gender' => 'Thamani ya jinsia ":gender" si sahihi. Thamani zinazoruhusiwa ni: :valid',
        ],

        'product-review' => [
            'id-required' => 'ID ya maoni ya bidhaa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/reviews/1" au ID ya nambari',
            'not-found' => 'Maoni ya bidhaa yenye ID ":id" hayajapatikana',
            'item-not-found' => 'Kitu ":id" hakijapatikana.',
            'product-id-required' => 'ID ya bidhaa inahitajika',
            'product-not-found' => 'Bidhaa haijapatikana',
            'rating-invalid' => 'Ukadiriaji lazima uwe kati ya 1 na 5',
            'title-required' => 'Kichwa cha maoni kinahitajika',
            'comment-required' => 'Maelezo ya maoni yanahitajika',
            'review-disabled' => 'Maoni ya bidhaa yamezimwa kwa sasa',
            'guest-review-disabled' => 'Maoni ya wageni hayaruhusiwi. Tafadhali ingia ili kutuma maoni',
            'owner-required' => 'Tafadhali ingia ili kusimamia maoni yako',
            'not-owned' => 'Maoni haya hayakuandikwa na wewe na hayawezi kurekebishwa wala kufutwa',
            'invalid-attachments' => 'Muundo wa viambatisho si sahihi.',
            'invalid-product-id-format' => 'Muundo wa ID ya bidhaa si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/products/1" au ID ya nambari',
        ],

        'customer-review' => [
            'id-required' => 'ID ya maoni ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-reviews/1" au ID ya nambari',
            'not-found' => 'Maoni ya mteja yenye ID ":id" hayajapatikana',
        ],

        'newsletter' => [
            'error-during-subscription' => 'Imeshindwa kukamilisha usajili kwa sasa. Tafadhali jaribu tena baadaye',
        ],

        'contact-us' => [
            'success' => 'Ulizo lako limetumwa kwa mafanikio. Tutakujibu hivi karibuni',
            'failed' => 'Imeshindwa kutuma ulizo lako kwa sasa. Tafadhali jaribu tena baadaye',
            'invalid-input' => 'Data ya fomu ya mawasiliano si sahihi',
        ],

        'customer-order' => [
            'id-required' => 'ID ya oda ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-orders/1" au ID ya nambari',
            'not-found' => 'Oda ya mteja yenye ID ":id" haijapatikana',
        ],

        'return' => [
            'not-found' => 'Ombi la kurudisha bidhaa halijapatikana.',
            'disabled' => 'Urudishaji wa bidhaa haujawashwa kwa duka hili.',
            'invalid-input' => 'Maelezo ya urudishaji yanakosekana au si sahihi.',
            'invalid-resolution-type' => 'Aina ya suluhisho lazima iwe "return" au "cancel_items".',
            'agreement-required' => 'Ni lazima ukubali sera ya urudishaji.',
            'invalid-order' => 'Oda iliyochaguliwa si halali.',
            'invalid-item' => 'Kitu kilichochaguliwa hakistahili kurudishwa.',
            'qty-exceeds' => 'Idadi iliyoombwa inazidi idadi inayoweza kurudishwa.',
            'invalid-package-condition' => 'Hali ya kifurushi lazima iwe "open" au "packed".',
            'invalid-image' => 'Faili moja au zaidi zilizopakiwa zina aina ya faili isiyoungwa mkono.',
            'invalid-custom-field' => 'Sehemu maalum isiyojulikana ":id".',
            'custom-field-required' => 'Sehemu ":field" inahitajika.',
            'invalid-custom-field-value' => 'Thamani ya ":field" si mojawapo ya chaguo zinazoruhusiwa.',
            'created' => 'Ombi la kurudisha bidhaa limeundwa kwa mafanikio.',
            'canceled' => 'Ombi la kurudisha bidhaa limeghairiwa kwa mafanikio.',
            'already-canceled' => 'Ombi la kurudisha bidhaa tayari limeghairiwa.',
            'cancel-not-allowed' => 'Ombi hili la kurudisha bidhaa haliwezi kughairiwa.',
            'close-not-allowed' => 'Ombi hili la kurudisha bidhaa haliwezi kufungwa.',
            'reopened' => 'Ombi la kurudisha bidhaa limefunguliwa tena kwa mafanikio.',
            'reopen-not-allowed' => 'Ombi hili la kurudisha bidhaa haliwezi kufunguliwa tena.',
            'closed' => 'Ombi la kurudisha bidhaa limefungwa kwa mafanikio.',
            'message-sent' => 'Ujumbe umetumwa kwa mafanikio.',
            'attachment-not-found' => 'Kiambatisho cha ujumbe hakijapatikana.',
        ],

        'eu-withdrawal' => [
            'not-found' => 'Tamko la kujiondoa halijapatikana.',
            'order-not-found' => 'Oda haikuweza kupatikana au haistahili kujiondoa.',
            'too-many-attempts' => 'Majaribio mengi mno. Tafadhali jaribu tena baada ya sekunde :seconds.',
            'created' => 'Tamko la kujiondoa limewasilishwa kwa mafanikio.',
        ],

        'customer-order-shipment' => [
            'id-required' => 'ID ya usafirishaji inahitajika',
            'not-found' => 'Usafirishaji wenye ID ":id" haujapatikana au si wa mteja huyu',
            'item-not-found' => 'Kitu cha usafirishaji chenye ID ":id" hakijapatikana au si cha mteja huyu',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-order-shipments/1" au ID ya nambari',
        ],

        'cancel-order' => [
            'order-id-required' => 'ID ya oda inahitajika ili kughairi oda',
            'not-found' => 'Oda yenye ID ":id" haijapatikana au si ya mteja huyu',
            'cancel-success' => 'Oda imeghairiwa kwa mafanikio',
            'cancel-failed' => 'Oda haiwezi kughairiwa. Huenda tayari imechakatwa, imesafirishwa, au imeghairiwa',
        ],

        'reorder' => [
            'order-id-required' => 'ID ya oda inahitajika ili kuagiza tena',
            'not-found' => 'Oda yenye ID ":id" haijapatikana au si ya mteja huyu',
            'reorder-success' => 'Vitu :count kutoka kwenye oda yako ya awali vimeongezwa kwenye kikapu chako',
            'no-items-added' => 'Hakuna vitu vilivyoweza kuongezwa kwenye kikapu. Huenda bidhaa zimeisha stoo au hazipatikani',
        ],

        'customer-downloadable-product' => [
            'id-required' => 'ID ya bidhaa ya kupakuliwa ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-downloadable-products/1" au ID ya nambari',
            'not-found' => 'Bidhaa ya kupakuliwa ya mteja yenye ID ":id" haijapatikana',

            'download' => [
                'unauthenticated' => 'Huruhusiwi: Uthibitishaji wa mteja unahitajika.',
                'not-found' => 'Bidhaa ya kupakuliwa haijapatikana.',
                'pending' => 'Upakuaji unasubiri. Tafadhali subiri oda itolewe faktura.',
                'limit-exceeded' => 'Kikomo cha upakuaji kimezidishwa.',
                'no-downloads-remaining' => 'Hakuna upakuaji zaidi unaopatikana.',
                'file-not-found' => 'Faili haijapatikana.',
                'link-not-found' => 'Kiungo cha kupakua hakijapatikana.',
            ],
        ],

        'customer-invoice' => [
            'id-required' => 'ID ya faktura ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-invoices/1" au ID ya nambari',
            'not-found' => 'Faktura ya mteja yenye ID ":id" haijapatikana',
        ],

        'auth' => [
            'no-token-provided' => 'Hakuna tokeni ya uthibitishaji iliyotolewa. Tafadhali toa tokeni katika kichwa cha Authorization kama "Bearer <token>" au katika sehemu ya input.token',
            'invalid-or-expired-token' => 'Tokeni si sahihi au muda wake umeisha',
            'request-not-found' => 'Ombi halijapatikana katika muktadha',
            'token-required' => 'Tokeni ya uthibitishaji inahitajika. Tafadhali toa tokeni katika kichwa cha Authorization kama "Bearer <token>"',
            'unknown-resource' => 'Rasilimali isiyojulikana',
            'cannot-update-other-profile' => 'Huruhusiwi: Huwezi kusasisha wasifu wa mteja mwingine',
            'resource-forbidden' => 'Huna idhini ya kufikia rasilimali hii.',
            'refresh-token-invalid' => 'Tokeni ya kuonyesha upya si sahihi au muda wake umeisha. Tafadhali ingia tena.',
            'too-many-login-attempts' => 'Majaribio mengi mno ya kuingia. Tafadhali jaribu tena baada ya sekunde :seconds.',
            'too-many-refresh-requests' => 'Tokeni imeonyeshwa upya mara nyingi mno. Tafadhali jaribu tena baada ya sekunde :seconds.',
            'rate-limit-exceeded' => 'Majaribio Mengi Mno.',
            'access-token-expired' => 'Muda wa tokeni ya ufikiaji umeisha. Ionyeshe upya ili kuendelea.',
            'logged-out-all' => 'Umeondolewa kwenye vipindi vyote.',
            'session-not-found' => 'Kipindi hakijapatikana.',
            'session-revoked' => 'Kipindi kimebatilishwa.',
        ],

        'upload' => [
            'invalid-base64' => 'Data ya picha iliyosimbwa kwa base64 si sahihi',
            'size-exceeds-limit' => 'Ukubwa wa picha haupaswi kuzidi 5MB',
            'invalid-format' => 'Muundo wa picha si sahihi. Tafadhali toa picha iliyosimbwa kwa base64 yenye mpango wa data URI (data:image/jpeg;base64,...)',
            'failed' => 'Upakiaji wa picha umeshindikana',
        ],

        'attribute' => [
            'code-already-exists' => 'Msimbo wa sifa tayari upo',
            'option-id-required' => 'Kigezo cha "attributeId" kinahitajika unapouliza chaguo za sifa moja kwa moja',
            'id-required' => 'ID ya sifa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/attributes/1" au ID ya nambari',
            'not-found' => 'Sifa haijapatikana',
        ],

        'attribute-option' => [
            'id-required' => 'ID ya chaguo la sifa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/attribute-options/1" au ID ya nambari',
            'not-found' => 'Chaguo la sifa halijapatikana',
        ],

        'channel' => [
            'id-required' => 'ID ya chaneli inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/channels/1" au ID ya nambari',
            'not-found' => 'Chaneli haijapatikana',
        ],

        'country-state' => [
            'id-required' => 'ID ya jimbo la nchi inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/country-states/1" au ID ya nambari',
            'not-found' => 'Jimbo la nchi halijapatikana',
            'country-id-required' => 'ID ya nchi inahitajika',
        ],

        'country' => [
            'id-required' => 'ID ya nchi inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/countries/1" au ID ya nambari',
            'not-found' => 'Nchi haijapatikana',
        ],

        'login' => [
            'invalid-credentials' => 'Barua pepe au nenosiri si sahihi',
            'account-suspended' => 'Akaunti yako imesimamishwa',
            'account-inactive' => 'Akaunti yako haijaamilishwa. Tafadhali wasiliana na usaidizi.',
            'email-not-verified' => 'Tafadhali thibitisha anwani yako ya barua pepe kabla ya kuingia.',
            'successful' => 'Umeingia kwa mafanikio',
            'invalid-request' => 'Ombi la kuingia si sahihi',
        ],

        'social-login' => [
            'signed-in' => 'Umeingia kwa mafanikio.',
            'token-required' => 'Tokeni ya kuingia kwa mtandao wa kijamii inahitajika.',
            'invalid-token' => 'Tokeni ya kuingia kwa mtandao wa kijamii si sahihi au muda wake umeisha. Tafadhali jaribu tena.',
            'google-not-configured' => 'Kuingia kwa Google hakujasanidiwa kwa duka hili.',
            'wrong-audience' => 'Tokeni hii ilitolewa kwa programu nyingine.',
            'email-required' => 'Mtoa huduma hakushiriki anwani ya barua pepe. Tafadhali jisajili kwa barua pepe badala yake.',
            'account-inactive' => 'Akaunti yako haijaamilishwa. Tafadhali wasiliana na usaidizi.',
            'provider-not-supported' => 'Mtoa huduma huyu wa kuingia kwa mtandao wa kijamii haungwi mkono.',
            'provider-disabled' => 'Mtoa huduma huyu wa kuingia kwa mtandao wa kijamii hajawashwa.',
        ],

        'checkout' => [
            'invalid-input' => 'Data iliyoingizwa si sahihi kwa operesheni ya malipo ya oda',
            'billing-address-required' => 'Anwani ya bili inahitajika',
            'shipping-address-required' => 'Anwani ya usafirishaji inahitajika kwa usafirishaji',
            'address-save-failed' => 'Imeshindwa kuhifadhi anwani',
            'address-saved' => 'Anwani imehifadhiwa kwa mafanikio',
            'shipping-method-required' => 'Njia ya usafirishaji inahitajika',
            'invalid-shipping-method' => 'Njia ya usafirishaji si sahihi au haipatikani',
            'shipping-method-save-failed' => 'Imeshindwa kuhifadhi njia ya usafirishaji',
            'shipping-method-saved' => 'Njia ya usafirishaji imehifadhiwa kwa mafanikio',
            'shipping-method-error' => 'Hitilafu wakati wa kuhifadhi njia ya usafirishaji',
            'payment-method-required' => 'Njia ya malipo inahitajika',
            'invalid-payment-method' => 'Njia ya malipo si sahihi au haipatikani',
            'payment-method-save-failed' => 'Imeshindwa kuhifadhi njia ya malipo',
            'payment-method-saved' => 'Njia ya malipo imehifadhiwa kwa mafanikio',
            'payment-method-error' => 'Hitilafu wakati wa kuhifadhi njia ya malipo',
            'order-placed' => 'Oda imewekwa kwa mafanikio',
            'order-redirect-required' => 'Njia hii ya malipo inahitaji mnunuzi akamilishe malipo kwenye lango la malipo. Mpeleke kwenye redirectUrl; oda huundwa mara lango la malipo linapothibitisha malipo.',
            'payment-started' => 'Malipo yameanzishwa. Mkabidhi mteja kwenye lango la malipo.',
            'payment-not-online' => 'Njia ya malipo iliyochaguliwa haihitaji malipo ya mtandaoni. Weka oda moja kwa moja.',
            'payment-not-configured' => 'Njia hii ya malipo haijasanidiwa.',
            'payment-currency-unsupported' => 'Njia hii ya malipo haiungi mkono sarafu ya duka. Sarafu zinazoungwa mkono: :currencies.',
            'payment-method-mismatch' => 'Njia ya malipo hailingani na ile iliyohifadhiwa kwenye kikapu.',
            'payment-initiation-failed' => 'Malipo hayakuweza kuanzishwa. Tafadhali jaribu tena au chagua njia nyingine ya malipo.',
            'paypal-smart-button-payment-flow' => 'Malipo ya PayPal Smart Button huanzishwa kwa cart/payments/initiate na kuthibitishwa kwa cart/payments/confirm, hayawekwi moja kwa moja.',
            'payment-reference-not-found' => 'Hakuna malipo yaliyopatikana kwa rejeleo hili.',
            'payment-reference-required' => 'Tuma rejeleo lililorejeshwa wakati malipo yalipoanzishwa.',
            'payment-no-confirmation' => 'Njia ya malipo iliyochaguliwa haihitaji uthibitisho.',
            'razorpay-fields-required' => 'ID ya oda ya Razorpay, ID ya malipo na sahihi vinahitajika.',
            'paypal-order-id-required' => 'ID ya oda ya PayPal inahitajika ili kuthibitisha malipo ya PayPal Smart Button.',
            'payment-not-verified' => 'Malipo hayakuweza kuthibitishwa.',
            'payment-confirmed' => 'Malipo yamethibitishwa na oda imewekwa.',
            'payment-pending' => 'Malipo bado hayajakamilika. Hakuna oda iliyowekwa.',
            'payment-awaiting-confirmation' => 'Oda imewekwa. PayPal bado haijathibitisha malipo.',
            'order-creation-failed' => 'Uundaji wa oda umeshindikana: ID ya oda ni null au oda haikuhifadhiwa',
            'order-retrieval-failed' => 'Imeshindwa kupata oda iliyoundwa',
            'order-creation-error' => 'Imeshindwa kuunda oda',
            'cart-empty' => 'Kikapu ni kitupu',
            'account-suspended' => 'Akaunti yako imesimamishwa. Tafadhali wasiliana na usaidizi.',
            'account-inactive' => 'Akaunti yako haifanyi kazi. Tafadhali wasiliana na usaidizi.',
            'minimum-order-not-met' => 'Kiasi cha chini cha oda ni :amount',
            'guest-checkout-not-allowed' => 'Tafadhali ingia ili kukamilisha ununuzi. Ununuzi kama mgeni haupatikani kwa kikapu hiki.',
            'email-required' => 'Anwani ya barua pepe inahitajika kwa uundaji wa oda',
            'unknown-operation' => 'Operesheni ya malipo ya oda isiyojulikana',
        ],

        'customer-addresses' => [
            'token-required' => 'Tokeni inahitajika ili kupata anwani za mteja',
            'invalid-or-expired-token' => 'Tokeni si sahihi au muda wake umeisha',
            'token-validation-failed' => 'Uthibitishaji wa tokeni umeshindikana',
        ],

        'product' => [
            'not-found' => 'Bidhaa haijapatikana',
            'not-found-with-sku' => 'Hakuna bidhaa iliyopatikana yenye SKU',
            'not-found-with-url-key' => 'Hakuna bidhaa iliyopatikana yenye ufunguo wa URL',
            'parameters-required' => 'Angalau kimojawapo cha vigezo vifuatavyo lazima kitolewe: "sku", "id", "urlKey"',
            'type' => 'Aina ya Bidhaa',
            'attribute-family' => 'Familia ya Sifa',
            'sku' => 'SKU',
            'name' => 'Jina',
            'description' => 'Maelezo',
            'short-description' => 'Maelezo Mafupi',
            'status' => 'Hali',
            'new' => 'Mpya',
            'featured' => 'Iliyoangaziwa',
            'price' => 'Bei',
            'special-price' => 'Bei Maalum',
            'weight' => 'Uzito',
            'cost' => 'Gharama',
            'length' => 'Urefu',
            'width' => 'Upana',
            'height' => 'Kimo',
            'color' => 'Rangi',
            'size' => 'Ukubwa',
            'brand' => 'Chapa',
            'super-attributes' => 'Sifa Kuu',
            'id-required' => 'ID ya bidhaa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/products/1" au ID ya nambari',
        ],

        'downloadable-product' => [
            'download-link-not-found' => 'Kiungo cha kupakua hakijapatikana au muda wake umeisha',
            'purchased-link-not-found' => 'Kiungo kilichonunuliwa hakijapatikana',
            'file-not-found' => 'Faili haijapatikana',
            'download-successful' => 'Faili iko tayari kupakuliwa',
            'token-required' => 'Tokeni ya upakuaji inahitajika',
            'invalid-token' => 'Tokeni ya upakuaji si sahihi au muda wake umeisha',
            'token-expired' => 'Muda wa tokeni ya upakuaji umeisha. Tafadhali zalisha tokeni mpya',
            'access-denied' => 'Ufikiaji umekataliwa: Huna ruhusa ya kupakua faili hii',
            'redirect-external-url' => 'Inaelekeza kwenye URL ya nje ya upakuaji',
            'file-error' => 'Hitilafu imetokea wakati wa kuchakata ombi lako la upakuaji',
            'unauthorized-access' => 'Huruhusiwi kufikia rasilimali ya upakuaji',
            'unauthenticated' => 'Huruhusiwi: Uthibitishaji wa mteja unahitajika',
            'link-id-required' => 'downloadableLinkPurchasedId inahitajika',
            'link-not-found' => 'Kiungo cha kupakua hakijapatikana',
            'not-owner' => 'Huruhusiwi: Kiungo hiki cha upakuaji si chako',
            'pending' => 'Upakuaji unasubiri. Tafadhali subiri oda itolewe faktura.',
            'limit-exceeded' => 'Kikomo cha upakuaji kimezidishwa',
            'no-downloads-left' => 'Hakuna upakuaji zaidi unaopatikana',
        ],

        'booking-slot' => [
            'id-required' => 'ID ya bidhaa ya uhifadhi inahitajika.',
            'date-required' => 'Tarehe inahitajika.',
            'product-not-found' => 'Bidhaa ya uhifadhi haijapatikana.',
            'invalid-type' => 'Aina hii ya uhifadhi haiungwi mkono.',
            'invalid-time-range' => 'Kipindi cha muda si sahihi.',
            'invalid-time-format' => 'Muundo wa muda si sahihi.',
        ],

        'resolver' => [
            'no-resolve-info' => 'GraphQL ResolveInfo haipatikani katika muktadha. Haiwezi kubainisha darasa la modeli.',
            'unknown-resource-class' => 'Imeshindwa kubainisha darasa la rasilimali kutoka kwa aina ya matokeo ya GraphQL',
        ],

        'docs' => [
            'openapi-unavailable' => 'OpenAPI Factory haikuweza kuundwa',
        ],

        'locale' => [
            'id-required' => 'ID ya lugha inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/locales/1" au ID ya nambari',
            'not-found' => 'Lugha haijapatikana',
        ],

        'search' => [
            'query-required' => 'Hoja ya utafutaji inahitajika.',
        ],

        'url-resolver' => [
            'path-required' => 'Njia (path) inahitajika.',
            'not-found' => 'Hakuna kinacholingana na njia hii.',
        ],

        'category' => [
            'id-required' => 'ID ya jamii inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/categories/1" au ID ya nambari',
            'not-found' => 'Jamii haijapatikana',
        ],

        'compare-item' => [
            'id-required' => 'ID ya kitu cha kulinganisha inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/compare-items/1" au ID ya nambari',
            'not-found' => 'Kitu cha kulinganisha hakijapatikana',
            'product-id-required' => 'ID ya bidhaa inahitajika',
            'customer-id-required' => 'ID ya mteja inahitajika',
            'product-not-found' => 'Bidhaa haijapatikana',
            'customer-not-found' => 'Mteja hajapatikana',
            'already-exists' => 'Bidhaa hii tayari iko kwenye orodha yako ya kulinganisha',
            'delete-all-success' => 'Vitu vyote vya kulinganisha vimeondolewa kwa mafanikio',
        ],

        'wishlist' => [
            'id-required' => 'ID ya kitu cha orodha ya matamanio inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/wishlists/1" au ID ya nambari',
            'not-found' => 'Kitu cha orodha ya matamanio hakijapatikana',
            'product-id-required' => 'ID ya bidhaa inahitajika',
            'customer-id-required' => 'ID ya mteja inahitajika',
            'product-not-found' => 'Bidhaa haijapatikana',
            'product-disabled' => 'Bidhaa hii imezimwa kwa sasa',
            'customer-not-found' => 'Mteja hajapatikana',
            'already-exists' => 'Bidhaa hii tayari iko kwenye orodha yako ya matamanio',
            'added' => 'Kitu Kimeongezwa kwa Mafanikio Kwenye Orodha ya Matamanio',
            'removed' => 'Kitu Kimeondolewa kwa Mafanikio Kwenye Orodha ya Matamanio',
            'product-removed' => 'Bidhaa imeondolewa',
            'wishlist-item-id-required' => 'ID ya kitu cha orodha ya matamanio inahitajika',
            'invalid-quantity' => 'Idadi lazima iwe kubwa kuliko 0',
            'move-to-cart-missing-options' => 'Bidhaa inakosa chaguo zinazohitajika. Tafadhali isanidi mwenyewe',
            'moved-to-cart-success' => 'Kitu kimehamishiwa kwenye kikapu kwa mafanikio',
            'delete-all-success' => 'Vitu vyote vya orodha ya matamanio vimeondolewa kwa mafanikio',
        ],

        'gdpr' => [
            'disabled' => 'Maombi ya data ya GDPR yamezimwa. Tafadhali washa GDPR kwenye usanidi wa msimamizi.',
            'unauthenticated' => 'Ni lazima uwe umeingia ili kusimamia maombi ya data ya GDPR.',
            'not-found' => 'Ombi la data ya GDPR halijapatikana',
            'type-required' => 'Aina ya ombi inahitajika',
            'type-invalid' => 'Aina ya ombi lazima iwe "delete" au "update"',
            'message-required' => 'Ujumbe unahitajika',
            'raised' => 'Ombi lako la data ya GDPR limewasilishwa kwa mafanikio.',
            'revoked' => 'Ombi lako la data ya GDPR limebatilishwa kwa mafanikio.',
            'revoke-not-allowed' => 'Ombi hili la data ya GDPR haliwezi tena kubatilishwa.',
            'deleted' => 'Ombi lako la data ya GDPR limefutwa kwa mafanikio.',
        ],

        'section' => [
            'id-required' => 'ID ya sehemu inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/sections/1" au ID ya nambari',
            'not-found' => 'Sehemu haijapatikana',
        ],

        'install' => [
            'starting' => 'Inaanza usakinishaji wa API Platform...',
            'completed-success' => '✓ Usakinishaji wa API Platform umekamilika kwa mafanikio!',
            'failed' => '✗ Usakinishaji umeshindikana: ',

            'provider-already-registered' => 'ℹ Service Provider tayari imesajiliwa',
            'provider-not-registered' => '⚠ Haikuweza kusajili Service Provider kiotomatiki. Ongeza :provider kwenye bootstrap/providers.php mwenyewe.',
            'provider-registered' => '✓ Service Provider imesajiliwa katika bootstrap/providers.php',
            'provider-file-not-found' => 'Faili haijapatikana: :file',
            'provider-permission-denied' => 'Ruhusa imekataliwa: Haiwezi kuandika kwenye :file. Tafadhali kagua ruhusa za faili.',

            'config-already-exists' => 'ℹ Faili ya usanidi tayari ipo',
            'config-published' => '✓ Usanidi wa API Platform umechapishwa kwenye config/',
            'config-source-not-found' => 'Faili chanzo ya usanidi haijapatikana: :file',
            'config-permission-denied' => 'Ruhusa imekataliwa: Haiwezi kuandika kwenye :directory. Tafadhali kagua ruhusa za saraka.',

            'translatable-not-found' => 'ℹ TranslatableModel haijapatikana - inarukwa',
            'translatable-already-abstract' => 'ℹ TranslatableModel tayari ni abstract',
            'translatable-made-abstract' => '✓ TranslatableModel imefanywa kuwa abstract',
            'translatable-permission-denied' => 'Ruhusa imekataliwa: Haiwezi kuandika kwenye :file. Tafadhali kagua ruhusa za faili.',

            'providers-already-registered' => 'ℹ Providers za API Platform tayari zimesajiliwa',
            'providers-registered' => '✓ Providers za API Platform zimesajiliwa katika bootstrap/app.php',
            'providers-file-not-found' => 'Faili haijapatikana: :file',
            'providers-permission-denied' => 'Ruhusa imekataliwa: Haiwezi kuandika kwenye :file. Tafadhali kagua ruhusa za faili.',
            'providers-not-found' => 'Haikuweza kupata uundaji wa Application katika bootstrap/app.php',

            'assets-published' => '✓ Rasilimali za kifurushi zimechapishwa',
            'running-migrations' => 'Inaendesha uhamishaji wa hifadhidata...',
            'migrations-completed' => '✓ Uhamishaji wa hifadhidata umekamilika',
            'clearing-caches' => 'Inafuta na kuboresha akiba...',
            'caches-optimized' => '✓ Akiba zimefutwa na kuboreshwa',
            'generating-api-key' => 'Inazalisha ufunguo wa API...',
            'api-key-generated' => '✓ Ufunguo wa API umezalishwa kwa mafanikio',
            'api-key-already-exists' => 'ℹ Ufunguo wa API wa duka la kawaida tayari upo - uzalishaji unarukwa',

            'migrations-error' => 'Uhamishaji wa hifadhidata umeshindikana.',
            'migrations-error-running' => 'Hitilafu wakati wa kuendesha uhamishaji wa hifadhidata: :error',
            'cache-clear-error' => 'Ufutaji wa akiba umeshindikana.',
            'cache-optimize-error' => 'Uboreshaji umeshindikana.',
            'cache-error' => 'Hitilafu wakati wa kufuta na kuboresha akiba: :error',
            'api-key-generation-error' => 'Uzalishaji wa ufunguo wa API umeshindikana.',
            'api-key-error' => 'Hitilafu wakati wa kuzalisha ufunguo wa API: :error',

            'key-management-required' => '--key inahitajika kwa kitendo cha :action',
            'key-rotation-error' => 'Hitilafu wakati wa kubadilisha ufunguo: :error',
            'key-deactivation-error' => 'Hitilafu wakati wa kuzima ufunguo: :error',
            'key-not-found' => 'Ufunguo wa API haujapatikana: :identifier',

            'maintenance-starting' => '🔄 Inaanza Matengenezo ya Funguo za API...',
            'maintenance-complete' => '✅ Matengenezo ya Funguo za API Yamekamilika',
            'cleanup-expired-keys' => '🧹 Inasafisha funguo zilizoisha muda...',
            'cleanup-expired-none' => '   ℹ️ Hakuna funguo zilizoisha muda za kusafisha',
            'invalidate-deprecated' => '⚠️ Inabatilisha funguo zilizoachwa kutumika...',
            'invalidate-deprecated-none' => '   ℹ️ Hakuna funguo zilizoachwa kutumika za kubatilisha',
            'notify-expiring' => '📧 Inatuma arifa za kuisha muda...',
            'notify-expiring-none' => '   ℹ️ Hakuna funguo zinazohitaji arifa',

            'key-rotated-success' => '✅ Ufunguo umebadilishwa kwa mafanikio!',
            'key-deactivated-success' => '✅ Ufunguo umezimwa kwa mafanikio!',
            'deactivation-cancelled' => 'Uzimaji umeghairiwa.',
            'cleanup-cancelled' => 'Usafishaji umeghairiwa.',

            'key-status-title' => 'Hali ya Ufunguo: :name',
            'key-status-active' => 'Inatumika: :status',
            'key-status-usable' => 'Unaweza Kutumika: :status',
            'key-status-expired' => 'Muda Umeisha: :status',
            'key-status-deprecated' => 'Umeachwa Kutumika: :status',
            'key-status-expires-at' => 'Unaisha Muda: :expires',
            'key-status-days-until-expiry' => 'Siku Hadi Kuisha Muda: :days',
            'key-status-last-used' => 'Ulitumika Mwisho: :date',
            'key-status-rotated-from' => 'Umebadilishwa Kutoka: :key',
            'key-status-rotated-keys' => 'Funguo Zilizobadilishwa Kutoka Huu: :count',

            'policy-compliance-summary' => 'Muhtasari wa Utiifu wa Sera ya Kubadilisha Funguo za API',
            'available-actions' => 'Vitendo vinavyopatikana: rotate, deactivate, cleanup, status, expiring, unused, summary',

            'asset-linked-success' => '✓ Rasilimali za API Platform zimeunganishwa kwa mafanikio',
            'symlink-create-failed' => 'Haikuweza kuunda symlink, inanakili rasilimali badala yake...',
            'asset-copy-warning' => 'Onyo: Haikuweza kuunganisha wala kunakili rasilimali za API Platform. Huenda usanidi wa mikono ukahitajika.',
            'asset-copied-success' => '✓ Rasilimali za API Platform zimenakiliwa kwa mafanikio',

            'key-name-required' => 'Jina la ufunguo wa duka haliwezi kuwa tupu.',
            'key-generated-success' => 'Ufunguo wa duka umezalishwa kwa mafanikio!',
            'key-details' => 'Maelezo ya Ufunguo:',
            'key-secure-warning' => 'Weka ufunguo huu salama! Utatumika katika kichwa cha X-STOREFRONT-KEY.',
            'key-share-warning' => 'Usishiriki ufunguo huu hadharani wala kuuweka kwenye udhibiti wa matoleo.',

            'key-already-exists' => 'Ufunguo wa duka wenye jina \':name\' tayari upo.',
            'cleanup-success' => '✅ Funguo :count zilizoisha muda zimesafishwa',
            'confirm-cleanup' => 'Hii itafuta kwa muda (soft-delete) funguo zote zilizoisha muda. Uendelee?',
            'confirm-deactivate' => 'Je, una uhakika unataka kuzima ufunguo: :name?',

            'old-key' => 'Ufunguo wa Zamani: :name',
            'old-key-id' => 'ID ya Ufunguo wa Zamani: :id',
            'deprecation-date' => 'Tarehe ya Kuachwa Kutumika: :date',
            'new-key' => 'Ufunguo Mpya: :name',
            'new-key-id' => 'ID ya Ufunguo Mpya: :id',
            'new-key-value' => 'Thamani ya Ufunguo Mpya: :key',
            'expires-at' => 'Unaisha Muda: :date',
            'invalid-action' => 'Kitendo si sahihi: :action',
            'key-active' => 'Inatumika: :status',
            'key-usable' => 'Unaweza Kutumika: :status',
            'key-expired' => 'Muda Umeisha: :status',
            'key-deprecated' => 'Umeachwa Kutumika: :status',
            'key-field-id' => 'ID',
            'key-field-name' => 'Jina',
            'key-field-key' => 'Ufunguo',
            'key-field-rate-limit' => 'Kikomo cha Kasi',
            'key-field-status' => 'Hali',
            'key-days' => ' siku',
            'key-never' => 'Kamwe',
            'key-requests-minute' => ' maombi/dakika',
            'key-unlimited' => 'Bila kikomo',
            'rate-limit-exceeded' => 'Kikomo cha kasi kilichoombwa kinazidi kiwango cha juu kinachoruhusiwa :max. Inaweka kuwa maombi :max/dakika.',

            'vendor-path-not-found' => 'Njia ya vendor ya API Platform haijapatikana katika: :path',
            'assets-already-linked' => 'Rasilimali za API Platform tayari zimeunganishwa katika: :path',
            'no-keys-expiring' => 'Hakuna funguo zinazoisha muda ndani ya siku :days zijazo',
            'keys-expiring-title' => 'Funguo zinazoisha muda ndani ya siku :days zijazo:',
            'key-display-format' => '• :name (ID: :id)',
            'key-expires-display' => '  Unaisha: :date (siku :days zimebaki)',
            'no-unused-keys' => 'Hakuna funguo ambazo hazijatumika (> siku :days)',
            'unused-keys-title' => 'Funguo ambazo hazijatumika (> siku :days):',
            'key-last-used-display' => '  Ulitumika Mwisho: :date',
            'total-keys' => 'Jumla ya Funguo: :count',
            'valid-keys' => 'Funguo Halali: :count',
            'expired-keys' => 'Funguo Zilizoisha Muda: :count',
            'deprecated-keys' => 'Funguo Zilizoachwa Kutumika: :count',
            'keys-expiring-soon' => 'Funguo Zinazoisha Muda Hivi Karibuni (siku 7): :count',
            'unused-keys-summary' => 'Funguo Ambazo Hazijatumika (siku 90): :count',
            'recently-rotated' => 'Zilizobadilishwa Hivi Karibuni (siku 30): :count',
            'cleanup-success-message' => '   ✅ Funguo :count zilizoisha muda zimesafishwa',
            'invalidate-success-message' => '   ✅ Funguo :count zilizoachwa kutumika zimebatilishwa',
            'notify-success-message' => '   ✅ Arifa :count za kuisha muda zimetumwa',
            'notify-failed-message' => '   ⚠️ Imeshindwa kuarifu kuhusu :key: :error',
            'process-exit-code' => 'Mchakato uliisha kwa msimbo wa kutoka :code (:text).',
            'publish-assets-warning' => 'Onyo: Haikuweza kuchapisha rasilimali za kifurushi. :error',
            'env-file-not-found' => 'Faili ya .env haijapatikana. Iunde kabla ya kusakinisha.',
            'env-permission-denied' => 'Faili ya .env haiwezi kuandikwa. Kagua ruhusa zake.',
            'env-config-saved' => '✓ Usanidi wa mazingira wa API Platform umehifadhiwa kwa mafanikio',
            'api-endpoints' => 'Vituo vya API:',
            'api-documentation' => 'Nyaraka za API: :url',
            'api-landing-page' => 'Ukurasa wa Mwanzo wa API: :url',
            'graphql-playground' => 'Uwanja wa Majaribio wa GraphQL: :url',
            'rest-api-storefront' => 'Swagger ya Rest API ya Duka: :url',
            'rest-api-admin' => 'Swagger ya Rest API ya Msimamizi: :url',
            'generating-jwt-keys' => 'Inazalisha funguo za kusaini za JWT kwa tokeni za API ya msimamizi...',
            'jwt-keys-generated' => '✓ Funguo za kusaini za JWT ziko tayari',
            'jwt-keys-warning' => 'Onyo: Haikuweza kuzalisha funguo za kusaini za JWT. Endesha php artisan bagisto-api:jwt-keys mwenyewe. :error',
            'admin-login' => 'Kuingia kwa API ya Msimamizi: :url',
            'admin-api-tokens' => 'Tokeni za API ya Msimamizi (miunganisho ya seva): :url',
            'key-rotation-invalid-key' => 'Haiwezi kubadilisha ufunguo usio halali au ulioisha muda',
            'env-file-not-found' => 'Faili ya .env haijapatikana',
            'env-permission-denied' => 'Ruhusa imekataliwa: Haiwezi kuandika kwenye faili ya .env. Tafadhali kagua ruhusa za faili.',
        ],

        'attribute-translation' => [
            'id-required' => 'ID ya tafsiri ya sifa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/attribute-translations/1" au ID ya nambari',
            'not-found' => 'Tafsiri ya sifa haijapatikana',
        ],

        'currency' => [
            'id-required' => 'ID ya sarafu inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/currencies/1" au ID ya nambari',
            'not-found' => 'Sarafu haijapatikana',
        ],

        'customer-address' => [
            'id-required' => 'ID ya anwani ya mteja inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-addresses/1" au ID ya nambari',
        ],

        'customer-order-shipment-item' => [
            'id-required' => 'ID ya kitu cha usafirishaji inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/customer-order-shipment-items/1" au ID ya nambari',
            'not-found' => 'Kitu cha usafirishaji hakijapatikana',
        ],

        'page' => [
            'id-required' => 'ID ya ukurasa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/pages/1" au ID ya nambari',
            'not-found' => 'Ukurasa haujapatikana',
        ],

        'page-translation' => [
            'id-required' => 'ID ya tafsiri ya ukurasa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/page-translations/1" au ID ya nambari',
            'not-found' => 'Tafsiri ya ukurasa haijapatikana',
        ],

        'product-bundle-option' => [
            'id-required' => 'ID ya chaguo la kifurushi inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-bundle-options/1" au ID ya nambari',
            'not-found' => 'Chaguo la kifurushi halijapatikana',
        ],

        'product-bundle-option-product' => [
            'id-required' => 'ID ya bidhaa ya chaguo la kifurushi inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-bundle-option-products/1" au ID ya nambari',
            'not-found' => 'Bidhaa ya chaguo la kifurushi haijapatikana',
        ],

        'product-downloadable-link' => [
            'id-required' => 'ID ya kiungo cha kupakua inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-downloadable-links/1" au ID ya nambari',
            'not-found' => 'Kiungo cha kupakua hakijapatikana',
        ],

        'product-downloadable-sample' => [
            'id-required' => 'ID ya sampuli ya kupakua inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-downloadable-samples/1" au ID ya nambari',
            'not-found' => 'Sampuli ya kupakua haijapatikana',
        ],

        'product-grouped-product' => [
            'id-required' => 'ID ya bidhaa ya kikundi inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-grouped-products/1" au ID ya nambari',
            'not-found' => 'Bidhaa ya kikundi haijapatikana',
        ],

        'product-images' => [
            'id-required' => 'ID ya picha ya bidhaa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-images/1" au ID ya nambari',
            'not-found' => 'Picha ya bidhaa haijapatikana',
        ],

        'product-videos' => [
            'id-required' => 'ID ya video ya bidhaa inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/product-videos/1" au ID ya nambari',
            'not-found' => 'Video ya bidhaa haijapatikana',
        ],

        'theme-customization' => [
            'id-required' => 'ID ya ubinafsishaji wa mandhari inahitajika',
            'invalid-id-format' => 'Muundo wa ID si sahihi. Unatarajiwa muundo wa IRI kama "/api/shop/theme-customizations/1" au ID ya nambari',
            'not-found' => 'Ubinafsishaji wa mandhari haujapatikana',
        ],

        'unknown-resource' => [
            'id-required' => 'ID ya rasilimali inahitajika',
            'not-found' => 'Rasilimali haijapatikana',
        ],
    ],

    'admin' => [
        'profile' => [
            'unauthenticated' => 'Hujathibitishwa.',
        ],

        'dashboard' => [
            'invalid-type' => 'Aina ya takwimu za dashibodi isiyojulikana. Aina halali: over-all, today, stock-threshold-products, total-sales, top-selling-products, top-customers.',
        ],

        'rma' => [
            'not-found' => 'Ombi la kurudisha bidhaa halijapatikana.',
            'invalid-input' => 'Maelezo ya urudishaji yanakosekana au si sahihi.',
            'invalid-order' => 'Oda iliyochaguliwa si halali.',
            'invalid-item' => 'Kitu kilichochaguliwa hakistahili kurudishwa.',
            'invalid-resolution-type' => 'Aina ya suluhisho lazima iwe "return" au "cancel_items".',
            'qty-exceeds' => 'Idadi iliyoombwa inazidi idadi inayoweza kurudishwa.',
            'created' => 'Ombi la kurudisha bidhaa limeundwa kwa mafanikio.',
            'status-updated' => 'Hali ya urudishaji imesasishwa kwa mafanikio.',
            'invalid-status' => 'Hali ya urudishaji si sahihi.',
            'reopened' => 'Ombi la kurudisha bidhaa limefunguliwa tena kwa mafanikio.',
            'reopen-not-allowed' => 'Ombi hili la kurudisha bidhaa haliwezi kufunguliwa tena.',
            'refund-failed' => 'Rejesho la pesa halikuweza kuundwa kwa urudishaji huu.',
            'message-sent' => 'Ujumbe umetumwa kwa mafanikio.',
            'no-permission' => 'Huna ruhusa ya kutekeleza kitendo hiki.',
            'reason-not-found' => 'Sababu ya urudishaji haijapatikana.',
            'reason-deleted' => 'Sababu ya urudishaji imefutwa kwa mafanikio.',
            'status-not-found' => 'Hali ya urudishaji haijapatikana.',
            'status-deleted' => 'Hali ya urudishaji imefutwa kwa mafanikio.',
            'status-default-undeletable' => 'Hali ya kawaida ya urudishaji haiwezi kufutwa.',
            'rule-not-found' => 'Kanuni ya urudishaji haijapatikana.',
            'rule-deleted' => 'Kanuni ya urudishaji imefutwa kwa mafanikio.',
            'custom-field-not-found' => 'Sehemu maalum ya urudishaji haijapatikana.',
            'custom-field-deleted' => 'Sehemu maalum ya urudishaji imefutwa kwa mafanikio.',
            'custom-field-options-required' => 'Angalau chaguo moja linahitajika kwa aina hii ya sehemu.',
            'mass-indices-required' => 'Angalau ID moja inahitajika.',
            'mass-delete-success' => 'Vitu vilivyochaguliwa vimefutwa.',
            'mass-update-success' => 'Vitu vilivyochaguliwa vimesasishwa.',
            'mass-value-invalid' => 'Thamani ya hali lazima iwe 0 au 1.',
            'image-not-found' => 'Picha ya urudishaji haijapatikana.',
            'attachment-not-found' => 'Kiambatisho cha ujumbe hakijapatikana.',
        ],

        'eu-withdrawal' => [
            'not-found' => 'Tamko la kujiondoa halijapatikana.',
            'no-permission' => 'Huna ruhusa ya kusimamia maombi ya kujiondoa ya EU.',
            'declined' => 'Ombi la kujiondoa limewekwa alama kuwa limekataliwa.',
            'refunded' => 'Ombi la kujiondoa limewekwa alama kuwa limerejeshewa pesa.',
            'confirmation-resent' => 'Barua pepe ya uthibitisho imetumwa tena kwa mafanikio.',
            'confirmation-failed' => 'Barua pepe ya uthibitisho haikuweza kutumwa.',
        ],

        'reporting' => [
            'invalid-entity' => 'Huluki ya ripoti isiyojulikana.',
            'invalid-type' => 'Aina ya takwimu za ripoti isiyojulikana kwa huluki hii.',
            'export-format-unsupported' => 'Miundo ya usafirishaji nje ya csv, xls na xlsx pekee ndiyo inayoungwa mkono.',
        ],

        'configuration' => [
            'unauthenticated' => 'Hujathibitishwa.',
            'no-permission' => 'Huna ruhusa ya kusasisha usanidi.',
            'slug-required' => 'Kigezo cha hoja `slug` kinahitajika.',
            'slug-not-found' => 'Hakuna sehemu ya usanidi iliyosajiliwa kwa slug iliyotolewa.',
            'values-required' => 'Angalau thamani moja inahitajika chini ya `values`.',
            'scope-escape' => 'Ufunguo `:key` uko nje ya mti mdogo wa slug iliyoombwa.',
            'unknown-field' => 'Ufunguo `:key` si sehemu ya usanidi iliyosajiliwa.',
            'validation-failed' => 'Thamani moja au zaidi za usanidi zimeshindwa uthibitishaji.',
            'file-upload-rest-only' => 'Upakiaji wa faili za binary kwa sehemu `:field` unaungwa mkono tu kupitia kituo cha REST cha multipart, si GraphQL.',
            'custom-view-readonly' => 'Sehemu `:field` ni sehemu maalum inayoonyeshwa na blade na haiwezi kusasishwa kupitia API.',
            'update-success' => 'Usanidi umesasishwa kwa mafanikio.',
        ],

        'customer' => [
            'not-found' => 'Mteja hajapatikana.',
            'no-permission' => 'Huna ruhusa ya kutekeleza kitendo hiki.',
            'has-active-orders' => 'Mteja ana oda zinazosubiri au zinazochakatwa na hawezi kufutwa.',
            'deleted' => 'Mteja amefutwa kwa mafanikio.',
            'mass-delete-indices-required' => 'Angalau ID moja ya mteja inahitajika.',
            'mass-delete-success' => 'Wateja wamefutwa.',
            'mass-update-indices-required' => 'Angalau ID moja ya mteja inahitajika.',
            'mass-update-value-invalid' => 'Thamani ya hali lazima iwe 0 au 1.',
            'mass-update-success' => 'Hali ya mteja imesasishwa.',

            'address' => [
                'not-found' => 'Anwani haijapatikana.',
                'not-owned' => 'Anwani hii si ya mteja aliyebainishwa.',
                'customer-id-required' => 'customerId inahitajika ili kumtambua mmiliki wa anwani.',
                'deleted' => 'Anwani imefutwa kwa mafanikio.',
            ],

            'note' => [
                'empty' => 'Maandishi ya dokezo yanahitajika.',
                'created' => 'Dokezo limeongezwa kwa mafanikio.',
            ],

            'review' => [
                'not-found' => 'Maoni hayajapatikana.',
                'no-permission' => 'Huna ruhusa ya kutekeleza kitendo hiki.',
                'invalid-status' => 'Hali lazima iwe mojawapo ya: pending, approved, disapproved.',
                'updated' => 'Maoni yamesasishwa kwa mafanikio.',
                'deleted' => 'Maoni yamefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Angalau ID moja ya maoni inahitajika.',
                'mass-delete-success' => 'Maoni yamefutwa.',
                'mass-update-indices-required' => 'Angalau ID moja ya maoni inahitajika.',
                'mass-update-value-invalid' => 'Thamani ya hali lazima iwe mojawapo ya: pending, approved, disapproved.',
                'mass-update-success' => 'Hali ya maoni imesasishwa.',
            ],

            'group' => [
                'not-found' => 'Kundi la wateja halijapatikana.',
                'deleted' => 'Kundi la wateja limefutwa kwa mafanikio.',
                'is-system' => 'Makundi ya wateja ya mfumo hayawezi kufutwa.',
                'has-customers' => 'Kundi la wateja lina wateja waliounganishwa nalo na haliwezi kufutwa.',
                'system-code-immutable' => 'Msimbo wa kundi la wateja la mfumo hauwezi kubadilishwa.',
                'system-flag-immutable' => 'Alama ya is_user_defined ya kundi la wateja la mfumo haiwezi kubadilishwa.',
                'mass-delete-indices-required' => 'Angalau ID moja ya kundi la wateja inahitajika.',
                'mass-delete-success' => 'Makundi ya wateja yamefutwa.',
            ],

            'gdpr' => [
                'not-found' => 'Ombi la GDPR halijapatikana.',
                'no-permission' => 'Huna ruhusa ya kutekeleza kitendo hiki.',
                'deleted' => 'Ombi la GDPR limefutwa kwa mafanikio.',
                'invalid-status' => 'Hali lazima iwe mojawapo ya: pending, processing, declined, approved, revoked.',
                'no-changes' => 'Angalau kimojawapo cha hali au ujumbe kinahitajika.',
                'already-processed' => 'Ombi hili la GDPR tayari limechakatwa na haliwezi kuendeshwa tena.',

                'process' => [
                    'approved' => 'Ombi la GDPR limeidhinishwa.',
                    'deleted' => 'Ombi la GDPR limeidhinishwa na mteja amefutwa.',
                ],
            ],
        ],

        'order' => [
            'not-found' => 'Oda haijapatikana.',

            'reorder' => [
                'success' => 'Kuagiza tena kumefanikiwa. Kikapu kipya cha rasimu kimeundwa.',
                'cannot-reorder' => 'Oda hii haiwezi kuagizwa tena (ni oda ya mgeni au kitu kimoja au zaidi haviuziki tena).',
                'failed' => 'Kuagiza tena kumeshindikana. Tafadhali jaribu tena.',
                'guest-not-supported' => 'Kuagiza tena hakuungwi mkono kwa oda za wageni.',
                'items-not-saleable' => 'Kitu kimoja au zaidi katika oda hii havipatikani tena kununuliwa.',
                'no-permission' => 'Huna ruhusa ya kuunda oda.',
                'disabled-in-settings' => 'Kuagiza tena na msimamizi kumezimwa katika mipangilio ya duka.',
            ],

            'actions' => [
                'cancel' => [
                    'closed' => 'Oda zilizofungwa haziwezi kughairiwa.',
                    'fraud' => 'Oda za ulaghai haziwezi kughairiwa.',
                    'nothing-to-cancel' => 'Hakuna cha kughairi kwenye oda hii.',
                    'already-processed' => 'Oda hii tayari imetolewa faktura au imesafirishwa na haiwezi tena kughairiwa. Badala yake unaweza kutoa rejesho la pesa.',
                    'no-permission' => 'Huna ruhusa ya kughairi oda.',
                    'success' => 'Oda imeghairiwa kwa mafanikio.',
                    'failed' => 'Haikuweza kughairi oda.',
                ],

                'comment' => [
                    'empty' => 'Maoni yanahitajika.',
                    'success' => 'Maoni yameongezwa kwenye oda.',
                    'failed' => 'Haikuweza kuongeza maoni.',
                ],

                'invoice' => [
                    'closed' => 'Oda zilizofungwa haziwezi kutolewa faktura.',
                    'fraud' => 'Oda za ulaghai haziwezi kutolewa faktura.',
                    'nothing-to-invoice' => 'Hakuna cha kutolea faktura kwenye oda hii.',
                    'already-invoiced' => 'Faktura tayari imezalishwa kwa oda hii.',
                    'paypal-standard-blocked' => 'Faktura haziwezi kuundwa kwa oda zilizolipwa kupitia PayPal Standard.',
                    'no-permission' => 'Huna ruhusa ya kuunda faktura.',
                    'items-required' => 'Angalau kitu kimoja chenye idadi chanya kinahitajika.',
                    'qty-exceeds' => 'Idadi iliyoombwa (:requested) inazidi idadi inayopatikana (:available) kwa SKU :sku.',
                    'not-found' => 'Faktura haijapatikana.',
                    'success' => 'Faktura imeundwa kwa mafanikio.',
                    'failed' => 'Haikuweza kuunda faktura.',
                    'pdf-failed' => 'Haikuweza kuzalisha PDF ya faktura.',
                    'email-invalid' => 'Barua pepe halali ya mpokeaji inahitajika.',
                    'duplicate-sent' => 'Barua pepe ya faktura imetumwa kwa :email.',
                    'mass-status-indices-required' => 'Angalau ID moja ya faktura inahitajika.',
                    'mass-status-value-invalid' => 'Hali lazima iwe mojawapo ya: pending, paid, overdue.',
                    'mass-status-success' => 'Hali ya faktura imesasishwa kwa mafanikio.',
                ],

                'shipment' => [
                    'closed' => 'Oda zilizofungwa haziwezi kusafirishwa.',
                    'fraud' => 'Oda za ulaghai haziwezi kusafirishwa.',
                    'nothing-to-ship' => 'Hakuna cha kusafirisha kwenye oda hii.',
                    'no-permission' => 'Huna ruhusa ya kusafirisha oda.',
                    'source-required' => 'Chanzo cha stoo kinahitajika.',
                    'items-required' => 'Angalau kitu kimoja chenye idadi chanya kinahitajika.',
                    'qty-exceeds' => 'Idadi iliyoombwa (:requested) inazidi idadi inayopatikana (:available) kwa SKU :sku.',
                    'inventory-insufficient' => 'Stoo katika chanzo kilichochaguliwa haitoshi kwa SKU :sku.',
                    'not-found' => 'Usafirishaji haujapatikana.',
                    'success' => 'Usafirishaji umeundwa kwa mafanikio.',
                    'failed' => 'Haikuweza kuunda usafirishaji.',
                ],

                'refund' => [
                    'closed' => 'Oda zilizofungwa haziwezi kurejeshewa pesa.',
                    'fraud' => 'Oda za ulaghai haziwezi kurejeshewa pesa.',
                    'nothing-to-refund' => 'Hakuna kilichobaki cha kurejesha kwenye oda hii.',
                    'no-permission' => 'Huna ruhusa ya kuunda marejesho ya pesa.',
                    'qty-exceeds' => 'Idadi iliyoombwa (:requested) inazidi idadi inayopatikana (:available) kwa SKU :sku.',
                    'amount-zero' => 'Kiasi cha rejesho kilichokokotolewa ni sifuri. Rekebisha idadi, usafirishaji au thamani za marekebisho.',
                    'amount-exceeds-max' => 'Kiasi cha rejesho (:amount) kinazidi kiasi cha juu kinachoweza kurejeshwa (:max).',
                    'not-found' => 'Rejesho halijapatikana.',
                    'success' => 'Rejesho limeundwa kwa mafanikio.',
                    'failed' => 'Haikuweza kuunda rejesho.',
                ],
            ],
        ],

        'appearance' => [
            'no-permission' => 'Huna ruhusa ya kusimamia mwonekano.',

            'theme' => [
                'not-found' => 'Mandhari hayajapatikana.',
                'not-installed' => 'Mandhari haya hayajasakinishwa.',
                'channel-ids-required' => 'Angalau chaneli moja inahitajika.',
                'unknown-channel' => 'Chaneli moja au zaidi hazipo.',
                'activated' => 'Mandhari yameamilishwa kwa mafanikio.',
            ],

            'section' => [
                'not-found' => 'Sehemu haijapatikana.',
                'invalid-payload' => 'Data ya sehemu isiyoungwa mkono.',
                'options-required' => 'Chaguo zinahitajika.',
                'status-required' => 'Hali inahitajika.',
                'section-ids-required' => 'Angalau sehemu moja inahitajika.',
                'reorder-single-scope' => 'Sehemu zinaweza kupangwa upya tu ndani ya mandhari na chaneli moja kwa wakati.',
                'reorder-incomplete' => 'Kupanga upya kunahitaji kila sehemu ya mandhari na chaneli, kwa mpangilio ambao zinapaswa kuonyeshwa.',
                'unknown-section' => 'Sehemu moja au zaidi hazipo.',
                'file-required' => 'Faili inahitajika.',
                'created' => 'Sehemu imeundwa kwa mafanikio.',
                'updated' => 'Sehemu imesasishwa kwa mafanikio.',
                'deleted' => 'Sehemu imefutwa kwa mafanikio.',
                'draft-saved' => 'Mabadiliko ya sehemu yameandaliwa kwa mafanikio.',
                'status-staged' => 'Hali ya sehemu imeandaliwa kwa mafanikio.',
                'order-staged' => 'Mpangilio wa sehemu umeandaliwa kwa mafanikio.',
                'duplicated' => 'Sehemu imenakiliwa kwa mafanikio.',
                'published' => 'Mabadiliko ya sehemu yamechapishwa kwa mafanikio.',
                'discarded' => 'Mabadiliko ya sehemu yametupwa kwa mafanikio.',
                'media-uploaded' => 'Media imepakiwa kwa mafanikio.',
            ],
        ],

        'sales' => [
            'no-permission' => 'Huna ruhusa ya kutazama rasilimali hii ya mauzo.',

            'invoice' => [
                'not-found' => 'Faktura haijapatikana.',
                'no-permission' => 'Huna ruhusa ya kutazama faktura.',
            ],

            'shipment' => [
                'not-found' => 'Usafirishaji haujapatikana.',
                'no-permission' => 'Huna ruhusa ya kutazama usafirishaji.',
            ],

            'refund' => [
                'not-found' => 'Rejesho halijapatikana.',
                'no-permission' => 'Huna ruhusa ya kutazama marejesho ya pesa.',
                'export-format-unsupported' => 'Usafirishaji nje wa csv, xls na xlsx pekee ndio unaoungwa mkono.',
            ],

            'transaction' => [
                'not-found' => 'Muamala haujapatikana.',
                'no-permission' => 'Huna ruhusa ya kutazama miamala.',

                'create' => [
                    'invoice-required' => 'Sehemu ya invoiceId inahitajika.',
                    'payment-method-required' => 'Sehemu ya paymentMethod inahitajika.',
                    'amount-invalid' => 'Sehemu ya amount inahitajika na lazima iwe nambari.',
                    'invoice-missing' => 'Faktura iliyobainishwa haikuweza kupatikana.',
                    'already-paid' => 'Faktura hii tayari imelipwa kikamilifu.',
                    'amount-exceeds' => 'Kiasi cha malipo kinazidi jumla kuu ya faktura.',
                    'amount-zero' => 'Kiasi cha malipo lazima kiwe kikubwa kuliko sifuri.',
                ],
            ],

            'booking' => [
                'not-found' => 'Uhifadhi haujapatikana.',
                'no-permission' => 'Huna ruhusa ya kutazama uhifadhi.',
            ],

            'export' => [
                'format-unsupported' => 'Usafirishaji nje wa csv, xls na xlsx pekee ndio unaoungwa mkono.',
            ],
        ],

        'cart' => [
            'not-found' => 'Kikapu hakijapatikana.',
            'not-draft' => 'Kikapu hiki hakiwezi kurekebishwa kupitia API ya msimamizi.',
            'product-required' => 'productId inahitajika.',
            'product-not-found' => 'Bidhaa haijapatikana.',
            'booking-unsupported' => 'Bidhaa za uhifadhi haziwezi kuongezwa kwenye oda ya rasimu ya msimamizi. Ununuzi wa uhifadhi lazima ufanywe kupitia duka la mteja.',
            'product-not-saleable' => 'Bidhaa hii haipatikani kwa mauzo (imeisha stoo au imezimwa) na haiwezi kuongezwa kwenye oda.',
            'qty-required' => 'qty inahitajika na lazima iwe object isiyo tupu ya itemId => quantity.',
            'cart-item-required' => 'cartItemId inahitajika.',
            'item-added' => 'Kitu kimeongezwa kwenye kikapu.',
            'item-add-failed' => 'Haikuweza kuongeza kitu kwenye kikapu.',
            'item-updated' => 'Vitu vya kikapu vimesasishwa.',
            'item-update-failed' => 'Haikuweza kusasisha vitu vya kikapu.',
            'item-removed' => 'Kitu kimeondolewa kwenye kikapu.',
            'item-remove-failed' => 'Haikuweza kuondoa kitu cha kikapu.',
            'address-saved' => 'Anwani imehifadhiwa.',
            'address-required' => 'Anwani ya bili inahitajika.',
            'address-incomplete' => ':field inahitajika ili kuhifadhi anwani.',
            'coupon-code-required' => 'Msimbo wa kuponi unahitajika.',
            'coupon-applied' => 'Kuponi imetumika.',
            'coupon-already-applied' => 'Kuponi tayari imetumika kwenye kikapu hiki.',
            'coupon-not-found' => 'Kuponi haijapatikana au haifanyi kazi.',
            'coupon-removed' => 'Kuponi imeondolewa.',
            'coupon-error' => 'Hitilafu imetokea wakati wa kutumia kuponi.',
            'unknown-error' => 'Hitilafu imetokea.',
            'draft-created' => 'Kikapu cha rasimu kimeundwa.',
            'draft-failed' => 'Haikuweza kuunda kikapu cha rasimu.',
            'addresses-required-for-shipping' => 'Anwani lazima zihifadhiwe kabla ya kuchagua njia ya usafirishaji.',
            'shipping-required-for-payment' => 'Njia ya usafirishaji lazima ichaguliwe kabla ya njia ya malipo.',
            'shipping-method-required' => 'Njia ya usafirishaji inahitajika.',
            'shipping-method-saved' => 'Njia ya usafirishaji imehifadhiwa.',
            'shipping-method-failed' => 'Haikuweza kuhifadhi njia ya usafirishaji.',
            'payment-method-required' => 'Njia ya malipo inahitajika.',
            'payment-method-saved' => 'Njia ya malipo imehifadhiwa.',
            'payment-method-failed' => 'Haikuweza kuhifadhi njia ya malipo.',

            'place-order' => [
                'success' => 'Oda imewekwa kwa mafanikio.',
                'failed' => 'Haikuweza kuweka oda.',
                'error' => 'Haikuweza kuweka oda: kikapu kina hitilafu.',
                'minimum-order-error' => 'Kiasi cha chini cha oda ni :amount. Ongeza vitu zaidi kabla ya kuweka oda.',
                'empty-cart' => 'Kikapu ni kitupu — ongeza vitu kabla ya kuweka oda.',
                'addresses-required' => 'Anwani za bili na usafirishaji lazima zihifadhiwe kabla ya kuweka oda.',
                'shipping-required' => 'Njia ya usafirishaji lazima ichaguliwe kabla ya kuweka oda.',
                'payment-required' => 'Njia ya malipo lazima ichaguliwe kabla ya kuweka oda.',
                'payment-method-unsupported' => 'cashondelivery na moneytransfer pekee ndizo zinazoungwa mkono kwa oda zinazowekwa na msimamizi.',
            ],
        ],

        'product' => [
            'not-found' => 'Bidhaa haijapatikana.',

            'mass-delete-success' => 'Bidhaa zimefutwa kwa mafanikio.',
            'mass-update-status-success' => 'Hali ya bidhaa imesasishwa kwa mafanikio.',
            'indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
            'indices-invalid' => 'Sehemu ya indices lazima iwe safu ya ID za bidhaa ambazo ni nambari kamili.',
            'value-invalid' => 'Sehemu ya value inahitajika na lazima iwe 0 au 1.',
            'mass-delete-failed' => 'Bidhaa moja au zaidi hazikuweza kufutwa.',
            'no-permission' => 'Huna ruhusa ya kusimamia bidhaa.',

            'copy-success' => 'Bidhaa imenakiliwa kwa mafanikio.',
            'copy-failed' => 'Imeshindwa kunakili bidhaa.',
            'copy-variant-not-supported' => 'Aina za bidhaa zinazoweza kusanidiwa haziwezi kunakiliwa. Badala yake nakili bidhaa mama inayoweza kusanidiwa.',

            'create' => [
                'created' => 'Bidhaa imeundwa kwa mafanikio.',
                'create-failed' => 'Imeshindwa kuunda bidhaa.',
                'sku-required' => 'Sehemu ya sku inahitajika.',
                'sku-unique' => 'sku hiyo tayari imechukuliwa.',
                'sku-invalid' => 'sku inaweza kuwa na herufi, nambari na vistari pekee (k.m. "sp-001").',
                'attribute-family-required' => 'Sehemu ya attribute_family_id inahitajika.',
                'attribute-family-not-found' => 'Familia ya sifa iliyochaguliwa haipo.',
                'type-required' => 'Sehemu ya type inahitajika.',
                'type-not-yet-supported' => 'Aina ya bidhaa ":type" haiungwi mkono na API hii. Aina zinazoruhusiwa: simple, virtual, downloadable, grouped, bundle, configurable, booking.',
                'super-attributes-required' => 'Sehemu ya super_attributes inahitajika wakati type=configurable. Toa ramani ya msimbo wa sifa (au ID) kwenda option_ids, k.m. { "color": [1,2], "size": [4,5] }.',
                'super-attributes-invalid' => 'Sehemu ya super_attributes lazima iwe ramani isiyo tupu ya msimbo wa sifa (au ID) kwenda orodha isiyo tupu ya option_ids.',
                'no-permission' => 'Huna ruhusa ya kuunda bidhaa.',
            ],

            'update' => [
                'updated' => 'Bidhaa imesasishwa kwa mafanikio.',
                'update-failed' => 'Imeshindwa kusasisha bidhaa.',
                'id-required' => 'ID ya bidhaa inahitajika.',
                'url-key-required' => 'Sehemu ya url_key haiwezi kuwa tupu.',
                'url-key-unique' => 'url_key hiyo tayari imechukuliwa na bidhaa nyingine.',
                'special-price-invalid' => 'special_price lazima iwe nambari ndogo kuliko price.',
                'special-price-date-range-invalid' => 'special_price_to lazima iwe siku ya special_price_from au baada yake.',
                'boolean-field-invalid' => 'Sehemu ya :field lazima iwe 0 au 1.',
                'categories-invalid' => 'Sehemu ya categories lazima iwe safu ya ID za jamii.',
                'channels-invalid' => 'Sehemu ya channels lazima iwe safu ya ID za chaneli.',
                'super-attributes-cannot-change' => 'super_attributes haiwezi kubadilishwa baada ya bidhaa kuundwa.',
                'sub-resource-stripped-images' => 'Picha lazima zisimamiwe kupitia POST /api/admin/catalog/products/{id}/images. Sehemu ya images imepuuzwa.',
                'sub-resource-stripped-inventories' => 'Stoo lazima zisimamiwe kupitia PUT /api/admin/catalog/products/{id}/inventories. Sehemu ya inventories imepuuzwa.',
                'sub-resource-stripped-customer-group-prices' => 'Bei za kundi la wateja lazima zisimamiwe kupitia /api/admin/catalog/products/{id}/customer-group-prices. Sehemu ya customer_group_prices imepuuzwa.',
                'translations-single-locale' => 'Lugha iliyoombwa pekee ndiyo imesasishwa. Ili kusasisha lugha :locales, tuma ombi tofauti lenye ?locale=<code> kwa kila moja.',
            ],

            'delete' => [
                'deleted' => 'Bidhaa imefutwa kwa mafanikio.',
                'delete-failed' => 'Imeshindwa kufuta bidhaa.',
            ],

            'image' => [
                'uploaded' => 'Picha ya bidhaa imepakiwa kwa mafanikio.',
                'updated' => 'Picha ya bidhaa imesasishwa kwa mafanikio.',
                'update-empty' => 'Tuma maandishi mbadala au nafasi ya kusasisha.',
                'reordered' => 'Picha za bidhaa zimepangwa upya kwa mafanikio.',
                'deleted' => 'Picha ya bidhaa imefutwa kwa mafanikio.',
                'image-required' => 'Faili ya picha inahitajika (sehemu ya multipart "image").',
                'image-invalid-type' => 'Aina ya picha lazima iwe mojawapo ya: bmp, jpeg, jpg, png, webp.',
                'image-too-large' => 'Picha ni kubwa mno. Ukubwa wa juu unaoruhusiwa ni 4 MB.',
                'not-found' => 'Picha ya bidhaa haijapatikana.',
                'no-permission' => 'Huna ruhusa ya kusimamia picha za bidhaa.',
                'upload-failed' => 'Imeshindwa kupakia picha ya bidhaa.',
                'reorder-failed' => 'Imeshindwa kupanga upya picha za bidhaa.',
                'delete-failed' => 'Imeshindwa kufuta picha ya bidhaa.',
                'order-required' => 'Safu ya "order" inahitajika na haipaswi kuwa tupu.',
                'order-invalid' => 'Kila ingizo katika "order" lazima liwe object yenye id na position.',
                'id-not-on-product' => 'Picha :id si ya bidhaa hii.',
                'graphql-upload-unsupported' => 'Upakiaji wa picha kupitia GraphQL hauungwi mkono. Tumia POST /api/admin/catalog/products/{product_id}/images yenye multipart/form-data.',
            ],

            'downloadable' => [
                'file-required' => 'Faili inahitajika (sehemu ya multipart "file").',
                'file-too-large' => 'Faili ni kubwa mno. Ukubwa wa juu unaoruhusiwa ni 128 MB.',
                'upload-failed' => 'Imeshindwa kupakia faili ya kupakuliwa.',
                'file-not-found' => 'Hakuna faili iliyohifadhiwa iliyopatikana kwa bidhaa na sifa hii.',
                'no-permission' => 'Huna ruhusa ya kusimamia faili za bidhaa za kupakuliwa.',
            ],

            'video' => [
                'uploaded' => 'Video ya bidhaa imepakiwa kwa mafanikio.',
                'deleted' => 'Video ya bidhaa imefutwa kwa mafanikio.',
                'video-required' => 'Faili ya video inahitajika (sehemu ya multipart "video").',
                'video-invalid-type' => 'Aina ya video lazima iwe mojawapo ya: mp4, webm, ogg, mov.',
                'video-too-large' => 'Video ni kubwa mno. Ukubwa wa juu unaoruhusiwa ni 100 MB.',
                'not-found' => 'Video ya bidhaa haijapatikana.',
                'no-permission' => 'Huna ruhusa ya kusimamia video za bidhaa.',
                'upload-failed' => 'Imeshindwa kupakia video ya bidhaa.',
                'delete-failed' => 'Imeshindwa kufuta video ya bidhaa.',
                'graphql-upload-unsupported' => 'Upakiaji wa video kupitia GraphQL hauungwi mkono. Tumia POST /api/admin/catalog/products/{product_id}/videos yenye multipart/form-data.',
            ],

            'inventory' => [
                'updated' => 'Stoo za bidhaa zimehifadhiwa kwa mafanikio.',
                'inventories-required' => 'Sehemu ya inventories inahitajika na lazima iwe ramani isiyo tupu ya inventory_source_id kwenda quantity.',
                'inventories-invalid' => 'Sehemu ya inventories lazima iwe ramani ya inventory_source_id (nambari kamili chanya) kwenda quantity (nambari kamili isiyo hasi).',
                'source-not-found' => 'Chanzo cha stoo :id hakipo.',
                'qty-invalid' => 'Kila idadi lazima iwe nambari kamili isiyo hasi.',
                'no-permission' => 'Huna ruhusa ya kusimamia stoo za bidhaa.',
                'not-found' => 'Bidhaa haijapatikana.',
            ],

            'customer-group-price' => [
                'created' => 'Bei ya kundi la wateja imeongezwa kwa mafanikio.',
                'updated' => 'Bei ya kundi la wateja imesasishwa kwa mafanikio.',
                'deleted' => 'Bei ya kundi la wateja imefutwa kwa mafanikio.',
                'qty-required' => 'Sehemu ya qty inahitajika.',
                'qty-invalid' => 'Sehemu ya qty lazima iwe nambari kamili kubwa kuliko au sawa na 1.',
                'value-type-required' => 'Sehemu ya value_type inahitajika.',
                'value-type-invalid' => 'Sehemu ya value_type lazima iwe "fixed" au "discount".',
                'value-required' => 'Sehemu ya value inahitajika.',
                'value-invalid' => 'Sehemu ya value lazima iwe nambari isiyo hasi.',
                'customer-group-not-found' => 'Kundi la wateja lililochaguliwa halipo.',
                'duplicate-qty-group' => 'Bei ya kundi la wateja kwa muunganiko huu wa (qty, customer_group_id) tayari ipo kwa bidhaa hii.',
                'not-found' => 'Bei ya kundi la wateja haijapatikana.',
                'no-permission' => 'Huna ruhusa ya kusimamia bei za bidhaa za makundi ya wateja.',
            ],
        ],

        'category' => [
            'not-found' => 'Jamii haijapatikana.',

            'created' => 'Jamii imeundwa kwa mafanikio.',
            'updated' => 'Jamii imesasishwa kwa mafanikio.',
            'deleted' => 'Jamii imefutwa kwa mafanikio.',
            'slug-required' => 'Sehemu ya slug inahitajika.',
            'slug-unique' => 'slug hiyo tayari imechukuliwa.',
            'name-required' => 'Sehemu ya name inahitajika.',
            'position-required' => 'Sehemu ya position inahitajika.',
            'attributes-required' => 'Angalau sifa moja inayoweza kuchujwa inahitajika.',
            'description-required-for-mode' => 'Maelezo yanahitajika kwa hali ya onyesho iliyochaguliwa.',
            'cannot-delete-root' => 'Jamii za mzizi na za mzizi wa chaneli haziwezi kufutwa.',
            'cannot-delete-channel-root' => 'Jamii hii ni mzizi wa chaneli na haiwezi kufutwa.',
            'parent-not-found' => 'Jamii mama haijapatikana.',
            'cannot-move-into-self' => 'Jamii haiwezi kuhamishiwa ndani yake yenyewe au ndani ya mojawapo ya jamii zake ndogo.',
            'delete-failed' => 'Jamii haikuweza kufutwa.',
            'no-permission' => 'Huna ruhusa ya kusimamia jamii.',
            'mass-delete-success' => 'Jamii zimefutwa kwa mafanikio.',
            'mass-update-status-success' => 'Hali ya jamii imesasishwa kwa mafanikio.',
            'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
            'mass-update-status-value-required' => 'Sehemu ya value inahitajika na lazima iwe 0 au 1.',
        ],

        'attribute' => [
            'not-found' => 'Sifa haijapatikana.',

            'create-success' => 'Sifa imeundwa kwa mafanikio.',
            'update-success' => 'Sifa imesasishwa kwa mafanikio.',
            'delete-success' => 'Sifa imefutwa kwa mafanikio.',
            'delete-failed' => 'Sifa haikuweza kufutwa.',
            'mass-delete-success' => 'Sifa zimefutwa kwa mafanikio.',
            'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',

            'code-immutable' => 'Msimbo wa sifa hauwezi kubadilishwa baada ya sifa kuundwa.',
            'type-immutable' => 'Aina ya sifa haiwezi kubadilishwa wakati ina thamani za bidhaa.',
            'locale-scope-immutable' => 'Haiwezi kubadilisha upeo wa lugha wakati sifa ina thamani za bidhaa.',
            'system-attribute' => 'Sifa za mfumo haziwezi kufutwa.',
            'in-use-family' => 'Sifa ni sehemu ya familia moja au zaidi za sifa (ID za vikundi: :ids). Kwanza iondoe kwenye familia hizo.',

            'option-not-found' => 'Chaguo la sifa halijapatikana.',
            'option-not-supported' => 'Aina ya sifa ":type" haiungi mkono chaguo. Sifa za aina ya select, multiselect, na checkbox pekee ndizo zinaweza kuwa na chaguo.',
            'option-in-use' => 'Chaguo hili linatumiwa na bidhaa :count na haliwezi kufutwa.',
            'option-delete-success' => 'Chaguo la sifa limefutwa kwa mafanikio.',
        ],

        'family' => [
            'not-found' => 'Familia ya sifa haijapatikana.',

            'created' => 'Familia ya sifa imeundwa kwa mafanikio.',
            'updated' => 'Familia ya sifa imesasishwa kwa mafanikio.',
            'deleted' => 'Familia ya sifa imefutwa kwa mafanikio.',
            'code-required' => 'Msimbo wa familia unahitajika.',
            'code-unique' => 'Msimbo wa familia lazima uwe wa kipekee.',
            'name-required' => 'Jina la familia linahitajika.',
            'group-code-required' => 'Kila kikundi cha sifa lazima kiwe na msimbo.',
            'group-name-required' => 'Kila kikundi cha sifa lazima kiwe na jina.',
            'group-column-invalid' => 'Safu wima ya kila kikundi cha sifa lazima iwe 1 au 2.',
            'group-name-duplicate' => 'Jina la kikundi cha sifa lazima liwe la kipekee ndani ya familia ya sifa.',
            'group-not-found' => 'Kikundi cha sifa hakijapatikana katika familia hii ya sifa.',
            'update-failed' => 'Familia ya sifa haikuweza kusasishwa.',
            'create-failed' => 'Familia ya sifa haikuweza kuundwa.',
            'default-delete-error' => 'Familia ya sifa ya kawaida haiwezi kufutwa.',
            'last-delete-error' => 'Angalau familia moja ya sifa inahitajika.',
            'attribute-product-error' => 'Familia hii ya sifa inatumiwa na bidhaa moja au zaidi. Zipangie bidhaa hizo familia nyingine kabla ya kuifuta.',
            'delete-failed' => 'Familia ya sifa haikuweza kufutwa.',
            'no-permission' => 'Huna ruhusa ya kusimamia familia za sifa.',
        ],

        'settings' => [
            'locale' => [
                'not-found' => 'Lugha haijapatikana.',
                'created' => 'Lugha imeundwa kwa mafanikio.',
                'updated' => 'Lugha imesasishwa kwa mafanikio.',
                'deleted' => 'Lugha imefutwa kwa mafanikio.',
                'cannot-delete-last' => 'Angalau lugha moja inahitajika — haiwezi kufuta lugha ya mwisho iliyobaki.',
                'cannot-delete-channel-default' => 'Lugha hii ni lugha ya kawaida ya chaneli moja au zaidi na haiwezi kufutwa.',
                'delete-failed' => 'Lugha haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia lugha.',
                'mass-delete-success' => 'Lugha zimefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
            ],

            'theme' => [
                'not-found' => 'Ubinafsishaji wa mandhari haujapatikana.',
                'created' => 'Ubinafsishaji wa mandhari umeundwa kwa mafanikio.',
                'updated' => 'Ubinafsishaji wa mandhari umesasishwa kwa mafanikio.',
                'deleted' => 'Ubinafsishaji wa mandhari umefutwa kwa mafanikio.',
                'delete-failed' => 'Ubinafsishaji wa mandhari haukuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia ubinafsishaji wa mandhari.',
                'mass-delete-success' => 'Ubinafsishaji wa mandhari umefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
                'mass-update-success' => 'Ubinafsishaji wa mandhari umesasishwa kwa mafanikio.',
                'mass-update-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
                'mass-update-value-invalid' => 'Sehemu ya value lazima iwe 0 au 1.',
            ],

            'inventory-source' => [
                'not-found' => 'Chanzo cha stoo hakijapatikana.',
                'created' => 'Chanzo cha stoo kimeundwa kwa mafanikio.',
                'updated' => 'Chanzo cha stoo kimesasishwa kwa mafanikio.',
                'deleted' => 'Chanzo cha stoo kimefutwa kwa mafanikio.',
                'code-unique' => 'Chanzo cha stoo chenye msimbo huu tayari kipo.',
                'last-delete-error' => 'Angalau chanzo kimoja cha stoo kinahitajika — haiwezi kufuta chanzo cha mwisho kilichobaki.',
                'in-use' => 'Chanzo hiki cha stoo kinarejelewa na stoo za bidhaa na hakiwezi kufutwa.',
                'delete-failed' => 'Chanzo cha stoo hakikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia vyanzo vya stoo.',
                'mass-delete-success' => 'Vyanzo vya stoo vimefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
            ],

            'exchange-rate' => [
                'not-found' => 'Kiwango cha kubadilisha hakijapatikana.',
                'created' => 'Kiwango cha kubadilisha kimeundwa kwa mafanikio.',
                'updated' => 'Kiwango cha kubadilisha kimesasishwa kwa mafanikio.',
                'deleted' => 'Kiwango cha kubadilisha kimefutwa kwa mafanikio.',
                'duplicate-pair' => 'Kiwango cha kubadilisha kwa sarafu hii lengwa tayari kipo. Sasisha safu iliyopo au uifute kwanza.',
                'delete-failed' => 'Kiwango cha kubadilisha hakikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia viwango vya kubadilisha.',
                'mass-delete-success' => 'Viwango vya kubadilisha vimefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
                'update-rates-success' => 'Viwango vya kubadilisha vimesasishwa kwa mafanikio.',
                'update-rates-failed' => 'Viwango vya kubadilisha havikuweza kusasishwa kutoka kwa mtoa huduma wa nje.',
                'provider-not-configured' => 'Hakuna mtoa huduma wa nje wa viwango vya kubadilisha aliyesanidiwa.',
            ],

            'tax-rate' => [
                'not-found' => 'Kiwango cha kodi hakijapatikana.',
                'created' => 'Kiwango cha kodi kimeundwa kwa mafanikio.',
                'updated' => 'Kiwango cha kodi kimesasishwa kwa mafanikio.',
                'deleted' => 'Kiwango cha kodi kimefutwa kwa mafanikio.',
                'delete-failed' => 'Kiwango cha kodi hakikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia viwango vya kodi.',
                'zip-code-required' => 'Sehemu ya zip_code inahitajika wakati is_zip ni false.',
                'zip-range-required' => 'zip_from na zip_to zote mbili zinahitajika wakati is_zip ni true.',
            ],

            'tax-category' => [
                'not-found' => 'Jamii ya kodi haijapatikana.',
                'created' => 'Jamii ya kodi imeundwa kwa mafanikio.',
                'updated' => 'Jamii ya kodi imesasishwa kwa mafanikio.',
                'deleted' => 'Jamii ya kodi imefutwa kwa mafanikio.',
                'code-unique' => 'Msimbo huo tayari umechukuliwa.',
                'cannot-delete-in-use' => 'Jamii hii ya kodi bado ina viwango vya kodi vilivyounganishwa na haiwezi kufutwa.',
                'delete-failed' => 'Jamii ya kodi haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia jamii za kodi.',
            ],

            'role' => [
                'not-found' => 'Wadhifa haujapatikana.',
                'created' => 'Wadhifa umeundwa kwa mafanikio.',
                'updated' => 'Wadhifa umesasishwa kwa mafanikio.',
                'deleted' => 'Wadhifa umefutwa kwa mafanikio.',
                'permissions-required' => 'Sehemu ya permissions inahitajika wakati permission_type ni custom.',
                'cannot-delete-in-use' => 'Wadhifa huu umepewa msimamizi mmoja au zaidi na hauwezi kufutwa.',
                'cannot-delete-last-role' => 'Angalau wadhifa mmoja unahitajika — haiwezi kufuta wadhifa wa mwisho uliobaki.',
                'cannot-change-last-all-access' => 'Wadhifa pekee wenye ufikiaji wote hauwezi kubadilishwa kuwa wadhifa maalum.',
                'delete-failed' => 'Wadhifa haukuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia mawadhifa.',
            ],

            'currency' => [
                'not-found' => 'Sarafu haijapatikana.',
                'created' => 'Sarafu imeundwa kwa mafanikio.',
                'updated' => 'Sarafu imesasishwa kwa mafanikio.',
                'deleted' => 'Sarafu imefutwa kwa mafanikio.',
                'code-required' => 'Sehemu ya code inahitajika.',
                'code-size' => 'Msimbo lazima uwe na herufi 3 za alfabeti kamili.',
                'code-unique' => 'Msimbo huo tayari umechukuliwa.',
                'name-required' => 'Sehemu ya name inahitajika.',
                'cannot-delete-last' => 'Angalau sarafu moja inahitajika — haiwezi kufuta sarafu ya mwisho iliyobaki.',
                'cannot-delete-channel-base' => 'Sarafu hii ni sarafu ya msingi ya chaneli moja au zaidi na haiwezi kufutwa.',
                'delete-failed' => 'Sarafu haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia sarafu.',

                'mass-delete-success' => 'Sarafu zimefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
            ],

            'channel' => [
                'not-found' => 'Chaneli haijapatikana.',

                'created' => 'Chaneli imeundwa kwa mafanikio.',
                'updated' => 'Chaneli imesasishwa kwa mafanikio.',
                'deleted' => 'Chaneli imefutwa kwa mafanikio.',
                'code-unique' => 'Msimbo huo tayari umechukuliwa.',
                'hostname-unique' => 'Jina la mwenyeji (hostname) tayari limechukuliwa.',
                'default-locale-mismatch' => 'default_locale_id lazima iwemo kwenye orodha ya locales.',
                'base-currency-mismatch' => 'base_currency_id lazima iwemo kwenye orodha ya currencies.',
                'unknown-locale' => 'ID moja au zaidi za lugha hazipo.',
                'unknown-currency' => 'ID moja au zaidi za sarafu hazipo.',
                'unknown-inventory-source' => 'ID moja au zaidi za inventory_source hazipo.',
                'unknown-root-category' => 'root_category_id haipo.',
                'cannot-delete-last' => 'Angalau chaneli moja inahitajika — haiwezi kufuta chaneli ya mwisho iliyobaki.',
                'cannot-delete-default' => 'Haiwezi kufuta chaneli ya kawaida ya programu.',
                'delete-failed' => 'Chaneli haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia chaneli.',
            ],

            'user' => [
                'not-found' => 'Mtumiaji msimamizi hajapatikana.',
                'created' => 'Mtumiaji msimamizi ameundwa kwa mafanikio.',
                'updated' => 'Mtumiaji msimamizi amesasishwa kwa mafanikio.',
                'deleted' => 'Mtumiaji msimamizi amefutwa kwa mafanikio.',
                'name-required' => 'Sehemu ya name inahitajika.',
                'email-required' => 'Sehemu ya email inahitajika.',
                'email-invalid' => 'Barua pepe lazima iwe anwani halali ya barua pepe.',
                'email-unique' => 'Barua pepe hiyo tayari imechukuliwa.',
                'password-required' => 'Sehemu ya password inahitajika.',
                'password-min' => 'Nenosiri lazima liwe na angalau herufi 6.',
                'role-required' => 'Sehemu ya role_id inahitajika.',
                'role-not-found' => 'Wadhifa uliochaguliwa haupo.',
                'status-invalid' => 'Hali lazima iwe 0 au 1.',
                'cannot-delete-self' => 'Huwezi kufuta akaunti yako mwenyewe ya msimamizi.',
                'cannot-delete-last-admin' => 'Angalau mtumiaji msimamizi mmoja anahitajika — haiwezi kufuta msimamizi wa mwisho aliyebaki.',
                'cannot-change' => ':name ya msimamizi wa mwisho mwenye ufikiaji wote haiwezi kubadilishwa.',
                'delete-failed' => 'Mtumiaji msimamizi hakuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia watumiaji wasimamizi.',
                'self-delete-password-required' => 'Sehemu ya password inahitajika ili kufuta akaunti yako mwenyewe.',
                'self-delete-incorrect-password' => 'Nenosiri si sahihi.',
                'self-deleted' => 'Akaunti yako ya msimamizi imefutwa.',
            ],

            'data-transfer' => [
                'import' => [
                    'not-found' => 'Uingizaji haujapatikana.',
                    'deleted' => 'Uingizaji umefutwa kwa mafanikio.',
                    'cancelled' => 'Uingizaji umeghairiwa kwa mafanikio.',
                    'cannot-cancel' => 'Uingizaji unaosubiri au unaochakatwa pekee ndio unaweza kughairiwa. Hali ya sasa: :state.',
                    'no-permission' => 'Huna ruhusa ya kusimamia uingizaji wa data.',
                    'delete-failed' => 'Uingizaji haukuweza kufutwa.',
                    'created' => 'Uingizaji umeundwa kwa mafanikio.',
                    'updated' => 'Uingizaji umesasishwa kwa mafanikio.',
                    'type-invalid' => 'Aina iliyochaguliwa si sahihi.',
                    'action-invalid' => 'Kitendo lazima kiwe mojawapo ya: append, delete.',
                    'validation-strategy-invalid' => 'Mkakati wa uthibitishaji lazima uwe mojawapo ya: stop-on-errors, skip-errors.',
                    'allowed-errors-invalid' => 'Hitilafu zinazoruhusiwa lazima ziwe nambari kamili ya 0 au zaidi.',
                    'field-separator-required' => 'Kitenganishi cha sehemu kinahitajika.',
                    'file-required' => 'Faili inahitajika.',
                    'file-invalid-type' => 'Faili lazima iwe mojawapo ya: csv, xls, xlsx, xml.',
                    'nothing-to-import' => 'Hakuna cha kuingiza.',
                    'not-valid' => 'Uingizaji si halali.',
                    'setup-queue-error' => 'Muunganisho wa foleni umewekwa kuwa sync; sanidi foleni halisi ili kuchakata uingizaji chinichini.',
                    'file-not-found' => 'Hakuna faili inayopatikana kupakuliwa.',
                    'error-report-not-found' => 'Hakuna ripoti ya hitilafu inayopatikana kupakuliwa.',
                    'sample-not-found' => 'Hakuna faili ya mfano inayopatikana kwa aina na muundo ulioombwa.',
                    'sample-format-invalid' => 'Muundo wa mfano lazima uwe mojawapo ya: csv, xls, xlsx, xml.',
                    'images-archive-too-large' => 'Kumbukumbu ya picha inaweza kuwa na faili :entries kwa kiwango cha juu na kufunguka hadi MB :size kwa kiwango cha juu.',
                ],
            ],
        ],

        'cms' => [
            'page' => [
                'not-found' => 'Ukurasa wa CMS haujapatikana.',

                'created' => 'Ukurasa wa CMS umeundwa kwa mafanikio.',
                'url-key-required' => 'Sehemu ya url_key inahitajika.',
                'url-key-unique' => 'url_key hiyo tayari imechukuliwa.',
                'url-key-invalid' => 'Muundo wa url_key si sahihi. Tumia herufi ndogo, nambari na vistari pekee.',
                'page-title-required' => 'Sehemu ya page_title inahitajika.',
                'html-content-required' => 'Sehemu ya html_content inahitajika.',
                'channels-required' => 'Angalau chaneli moja lazima ichaguliwe.',
                'channels-invalid' => 'Chaneli moja au zaidi si sahihi.',

                'updated' => 'Ukurasa wa CMS umesasishwa kwa mafanikio.',

                'deleted' => 'Ukurasa wa CMS umefutwa kwa mafanikio.',
                'delete-failed' => 'Ukurasa wa CMS haukuweza kufutwa.',

                'mass-deleted' => 'Kurasa za CMS zimefutwa kwa mafanikio.',
                'indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
                'indices-invalid' => 'Sehemu ya indices lazima iwe safu ya ID za kurasa za CMS.',

                'no-permission' => 'Huna ruhusa ya kusimamia kurasa za CMS.',
            ],
        ],

        'marketing' => [
            'catalog-rule' => [
                'not-found' => 'Kanuni ya katalogi haijapatikana.',
                'created' => 'Kanuni ya katalogi imeundwa kwa mafanikio.',
                'updated' => 'Kanuni ya katalogi imesasishwa kwa mafanikio.',
                'deleted' => 'Kanuni ya katalogi imefutwa kwa mafanikio.',
                'delete-failed' => 'Kanuni ya katalogi haikuweza kufutwa.',
                'mass-delete-indices-required' => 'Hakuna ID za kanuni za katalogi zilizotolewa kwa ufutaji wa wingi.',
                'mass-delete-success' => 'Kanuni za katalogi zilizochaguliwa zimefutwa kwa mafanikio.',
                'no-permission' => 'Huna ruhusa ya kusimamia kanuni za katalogi.',
            ],

            'campaign' => [
                'not-found' => 'Kampeni haijapatikana.',
                'created' => 'Kampeni imeundwa kwa mafanikio.',
                'updated' => 'Kampeni imesasishwa kwa mafanikio.',
                'deleted' => 'Kampeni imefutwa kwa mafanikio.',
                'delete-failed' => 'Kampeni haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia kampeni.',

                'send' => [
                    'id-required' => 'ID ya kampeni inahitajika.',
                    'inactive' => 'Haiwezi kutuma kampeni isiyofanya kazi. Iwashe kwanza.',
                    'queued' => 'Kampeni imewekwa kwenye foleni kwa wapokeaji :count.',
                ],
            ],

            'sitemap' => [
                'not-found' => 'Sitemap haijapatikana.',
                'created' => 'Sitemap imeundwa kwa mafanikio.',
                'updated' => 'Sitemap imesasishwa kwa mafanikio.',
                'deleted' => 'Sitemap imefutwa kwa mafanikio.',
                'delete-failed' => 'Sitemap haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia sitemap.',

                'generate' => [
                    'id-required' => 'ID ya sitemap inahitajika.',
                    'no-channels' => 'Sitemap hii haihusishi chaneli yoyote, kwa hivyo hakuna cha kuzalisha. Kwanza ipe angalau chaneli moja.',
                    'success' => 'Sitemap imezalishwa upya kwa mafanikio.',
                    'failed' => 'Uzalishaji wa sitemap umeshindikana: :message',
                ],
            ],

            'cart-rule' => [
                'not-found' => 'Kanuni ya kikapu haijapatikana.',
                'id-required' => 'ID ya kanuni ya kikapu inahitajika.',
                'copy-of' => 'Nakala ya :value',
                'copied' => 'Kanuni ya kikapu imenakiliwa kwa mafanikio.',
                'created' => 'Kanuni ya kikapu imeundwa kwa mafanikio.',
                'updated' => 'Kanuni ya kikapu imesasishwa kwa mafanikio.',
                'deleted' => 'Kanuni ya kikapu imefutwa kwa mafanikio.',
                'delete-failed' => 'Kanuni ya kikapu haikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia kanuni za kikapu.',
                'mass-delete-success' => 'Kanuni za kikapu zimefutwa kwa mafanikio.',
                'mass-delete-indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu.',
                'action-type-invalid' => 'action_type lazima iwe mojawapo ya: by_percent, by_fixed, cart_fixed, buy_x_get_y.',
                'coupon-code-required' => 'coupon_code inahitajika wakati coupon_type=1 na use_auto_generation=0.',
                'coupon-code-unique' => 'Msimbo huu wa kuponi tayari unatumika.',
            ],

            'template' => [
                'campaign-associated' => 'Kiolezo hiki cha barua pepe kinatumiwa na kampeni, kwa hivyo hakiwezi kufutwa. Kwanza kiondoe kwenye kampeni.',
                'not-found' => 'Kiolezo cha barua pepe hakijapatikana.',
                'created' => 'Kiolezo cha barua pepe kimeundwa kwa mafanikio.',
                'updated' => 'Kiolezo cha barua pepe kimesasishwa kwa mafanikio.',
                'deleted' => 'Kiolezo cha barua pepe kimefutwa kwa mafanikio.',
                'delete-failed' => 'Kiolezo cha barua pepe hakikuweza kufutwa.',
                'status-invalid' => 'Hali lazima iwe mojawapo ya: active, inactive, draft.',
                'no-permission' => 'Huna ruhusa ya kusimamia violezo vya barua pepe.',
            ],

            'event' => [
                'campaign-associated' => 'Tukio hili linatumiwa na kampeni, kwa hivyo haliwezi kufutwa. Kwanza liondoe kwenye kampeni.',
                'not-found' => 'Tukio la uhamasishaji halijapatikana.',
                'created' => 'Tukio la uhamasishaji limeundwa kwa mafanikio.',
                'updated' => 'Tukio la uhamasishaji limesasishwa kwa mafanikio.',
                'deleted' => 'Tukio la uhamasishaji limefutwa kwa mafanikio.',
                'delete-failed' => 'Tukio la uhamasishaji halikuweza kufutwa.',
                'no-permission' => 'Huna ruhusa ya kusimamia matukio ya uhamasishaji.',
            ],

            'search-synonym' => [
                'not-found' => 'Kisawe cha utafutaji hakijapatikana.',
                'created' => 'Kisawe cha utafutaji kimeundwa kwa mafanikio.',
                'updated' => 'Kisawe cha utafutaji kimesasishwa kwa mafanikio.',
                'deleted' => 'Kisawe cha utafutaji kimefutwa kwa mafanikio.',
                'mass-deleted' => 'Visawe vya utafutaji vimefutwa kwa mafanikio.',
                'delete-failed' => 'Kisawe cha utafutaji hakikuweza kufutwa.',
                'indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu ya ID za visawe vya utafutaji.',
                'no-permission' => 'Huna ruhusa ya kusimamia visawe vya utafutaji.',
            ],

            'url-rewrite' => [
                'not-found' => 'Uandishi upya wa URL haujapatikana.',
                'created' => 'Uandishi upya wa URL umeundwa kwa mafanikio.',
                'updated' => 'Uandishi upya wa URL umesasishwa kwa mafanikio.',
                'deleted' => 'Uandishi upya wa URL umefutwa kwa mafanikio.',
                'delete-failed' => 'Uandishi upya wa URL haukuweza kufutwa.',
                'mass-deleted' => 'Uandishi upya wa URL umefutwa kwa mafanikio.',
                'indices-required' => 'Angalau ID moja ya uandishi upya wa URL inahitajika.',
                'no-permission' => 'Huna ruhusa ya kusimamia uandishi upya wa URL.',
            ],

            'cart-rule-coupon' => [
                'cart-rule-not-found' => 'Kanuni ya kikapu haijapatikana.',
                'not-found' => 'Kuponi haijapatikana.',
                'code-taken' => 'Kuponi yenye msimbo huu tayari ipo.',
                'format-invalid' => 'Muundo lazima uwe mojawapo ya: alphabetic, alphanumeric, numeric.',
                'indices-required' => 'Sehemu ya indices inahitajika na lazima iwe safu isiyo tupu ya ID za kuponi.',
                'created' => 'Kuponi imeundwa kwa mafanikio.',
                'generated' => 'Kuponi :count zimezalishwa kwa mafanikio.',
                'deleted' => 'Kuponi imefutwa kwa mafanikio.',
                'mass-deleted' => 'Kuponi :count zimefutwa kwa mafanikio.',
                'no-permission' => 'Huna ruhusa ya kusimamia kuponi za kanuni za kikapu.',
            ],

            'subscriber' => [
                'not-found' => 'Msajili wa jarida hajapatikana.',
                'updated' => 'Usajili umesasishwa kwa mafanikio.',
                'deleted' => 'Usajili umefutwa kwa mafanikio.',
                'is-subscribed-required' => 'Sehemu ya is_subscribed inahitajika.',
                'no-permission' => 'Huna ruhusa ya kusimamia wasajili wa jarida.',
            ],

            'search-term' => [
                'not-found' => 'Neno la utafutaji halijapatikana.',
                'updated' => 'Neno la utafutaji limesasishwa kwa mafanikio.',
                'deleted' => 'Neno la utafutaji limefutwa kwa mafanikio.',
                'mass-deleted' => 'Maneno ya utafutaji yamefutwa kwa mafanikio.',
                'term-required' => 'Sehemu ya term inahitajika.',
                'redirect-url-invalid' => 'redirect_url lazima iwe URL halali.',
                'indices-required' => 'Angalau ID moja lazima itolewe katika indices.',
                'no-permission' => 'Huna ruhusa ya kusimamia maneno ya utafutaji.',
            ],
        ],

        'customer-api-sessions' => [
            'menu' => [
                'title' => 'Vipindi vya API',
            ],

            'acl' => [
                'title' => 'Vipindi vya API',
                'delete' => 'Batilisha',
            ],

            'index' => [
                'title' => 'Vipindi vya API vya Wateja',
                'info' => 'Wateja walioingia kwenye API ya duka kutoka programu kama vile za wavuti, simu, POS au kompyuta ya mezani. Kubatilisha kipindi huondoa kifaa hicho mara moja.',
            ],

            'fields' => [
                'customer' => 'Mteja',
                'email' => 'Barua Pepe',
                'channel' => 'Chaneli',
            ],

            'datagrid' => [
                'revoke-all' => 'Batilisha Vipindi Vyote vya Mteja',
            ],

            'card' => [
                'title' => 'Vipindi vya API (:count)',
                'empty' => 'Mteja huyu hana vipindi vya API vinavyotumika.',
            ],

            'errors' => [
                'no-permission' => 'Huna ruhusa ya kusimamia vipindi vya API vya wateja.',
            ],
        ],

        'customer-auth' => [
            'configuration' => [
                'title' => 'Uthibitishaji wa Wateja',
                'info' => 'Muda wa tokeni, vikomo na kanuni za vipindi kwa uingiaji wa wateja wa duka.',

                'tokens' => [
                    'title' => 'Muda wa Tokeni',
                    'info' => 'Muda ambao tokeni za ufikiaji, tokeni za kuonyesha upya na vipindi hubaki halali. Mabadiliko yanatumika kwa tokeni zitakazotolewa baadaye.',
                    'access-token-ttl' => 'Muda wa Tokeni ya Ufikiaji (dakika)',
                    'access-token-ttl-info' => 'Kati ya dakika 5 na 60. Kawaida ni 15.',
                    'refresh-token-ttl' => 'Muda wa Tokeni ya Kuonyesha Upya (siku)',
                    'refresh-token-ttl-info' => 'Kati ya siku 1 na 90. Kawaida ni 30.',
                    'session-lifetime' => 'Muda wa Juu Kabisa wa Kipindi (siku)',
                    'session-lifetime-info' => 'Kati ya siku 1 na 365. Kawaida ni 90. Baada ya hapo mteja lazima aingie tena, haijalishi kipindi kinaonyeshwa upya mara ngapi.',
                    'max-sessions' => 'Idadi ya Juu ya Vipindi Vinavyotumika kwa Kila Mteja',
                    'max-sessions-info' => 'Kikomo kinapofikiwa, kipindi cha zamani zaidi kinamalizwa. Kati ya 0 na 100. 0 inamaanisha hakuna kikomo.',
                ],

                'rate-limits' => [
                    'title' => 'Vikomo vya Kasi',
                    'info' => 'Idadi ya juu ya maombi ya API ya duka kwa dakika kwa kila mteja aliyeingia.',
                    'requests-per-minute' => 'Maombi kwa Dakika kwa Kila Mteja Aliyeingia',
                    'requests-per-minute-info' => 'Kati ya 1 na 100000. Kawaida ni 120.',
                ],

                'login-protection' => [
                    'title' => 'Ulinzi wa Kuingia',
                    'info' => 'Idadi ya majaribio yaliyoshindwa ya kuingia na ya kuonyesha upya tokeni yanayoruhusiwa kabla mteja kulazimika kusubiri.',
                    'login-max-attempts' => 'Majaribio Yaliyoshindwa ya Kuingia Kabla ya Kufungiwa',
                    'login-max-attempts-info' => 'Kwa kila barua pepe na anwani ya IP. Kati ya 3 na 20. Kawaida ni 5.',
                    'login-lockout-seconds' => 'Muda wa Kufungiwa Kuingia (sekunde)',
                    'login-lockout-seconds-info' => 'Kati ya 60 na 3600. Kawaida ni 60.',
                    'refresh-requests-per-minute' => 'Uonyeshaji Upya wa Tokeni kwa Dakika kwa Kila Kipindi',
                    'refresh-requests-per-minute-info' => 'Kati ya 1 na 60. Kawaida ni 10.',
                ],

                'security' => [
                    'title' => 'Usalama',
                    'info' => 'Kinachomaliza vipindi vingine vya mteja.',
                    'revoke-sessions-on-password-change' => 'Batilisha Vipindi Nenosiri Linapobadilishwa',
                ],

                'retention' => [
                    'title' => 'Uhifadhi wa Data',
                    'info' => 'Muda ambao vipindi vya wateja vilivyomalizika vinahifadhiwa.',
                    'session-prune-days' => 'Hifadhi Vipindi Vilivyomalizika (siku)',
                    'session-prune-days-info' => 'Vipindi vilivyobatilishwa au vilivyoisha muda hufutwa baada ya idadi hii ya siku. Kati ya 1 na 365. Kawaida ni 30.',
                ],
            ],
        ],

        'auth' => [
            'configuration' => [
                'title' => 'Uthibitishaji wa Msimamizi',
                'info' => 'Muda wa tokeni, vikomo vya kasi na kanuni za usalama kwa uingiaji wa API ya msimamizi na tokeni za API.',

                'tokens' => [
                    'title' => 'Muda wa Tokeni',
                    'info' => 'Muda ambao tokeni za ufikiaji, tokeni za kuonyesha upya na vipindi hubaki halali. Mabadiliko yanatumika kwa tokeni zitakazotolewa baadaye.',
                    'access-token-ttl' => 'Muda wa Tokeni ya Ufikiaji (dakika)',
                    'access-token-ttl-info' => 'Kati ya dakika 5 na 60. Kawaida ni 15.',
                    'refresh-token-ttl' => 'Muda wa Tokeni ya Kuonyesha Upya (siku)',
                    'refresh-token-ttl-info' => 'Kati ya siku 1 na 90. Kawaida ni 30.',
                    'session-lifetime' => 'Muda wa Juu Kabisa wa Kipindi (siku)',
                    'session-lifetime-info' => 'Kati ya siku 1 na 365. Kawaida ni 90. Baada ya hapo msimamizi lazima aingie tena, haijalishi kipindi kinaonyeshwa upya mara ngapi.',
                ],

                'rate-limits' => [
                    'title' => 'Vikomo vya Kasi',
                    'info' => 'Idadi ya juu ya maombi ya API ya msimamizi kwa dakika.',
                    'session-requests-per-minute' => 'Maombi kwa Dakika kwa Kila Msimamizi Aliyeingia',
                    'api-token-requests-per-minute' => 'Maombi kwa Dakika kwa Kila Tokeni ya API',
                    'session-requests-per-minute-info' => 'Kati ya 1 na 100000. Kawaida ni 60.',
                    'api-token-requests-per-minute-info' => 'Kati ya 1 na 100000. Kawaida ni 60.',
                    'unauthenticated-requests-per-minute' => 'Maombi kwa Dakika bila Tokeni, kwa Kila Anwani ya IP',
                    'unauthenticated-requests-per-minute-info' => 'Kati ya 10 na 1000. Kawaida ni 60. Yanajumuisha maombi ya kuingia, uthibitishaji wa hatua mbili, kuonyesha upya na nenosiri.',
                ],

                'security' => [
                    'title' => 'Usalama',
                    'info' => 'Kanuni za ubatilishaji, muda wa kuisha wa tokeni za API na ufungaji wa kikoa.',
                    'revoke-sessions-on-password-change' => 'Batilisha Vipindi Nenosiri Linapobadilishwa',
                    'revoke-api-tokens-on-password-change' => 'Batilisha Tokeni za API Nenosiri Linapobadilishwa',
                    'allow-non-expiring-api-tokens' => 'Ruhusu Tokeni za API Zisizoisha Muda',
                    'domain-binding-mode' => 'Hali ya Ufungaji wa Kikoa',
                    'domain-binding-mode-info' => 'DNS hukagua kwamba ombi linatoka kwenye anwani ya IP ambayo kikoa cha tokeni kinaelekeza. Origin hukagua kichwa cha Origin au Referer na inafaa tu kwa wapigaji wa kivinjari.',
                    'domain-binding-dns' => 'DNS (anwani ya IP ya mteja)',
                    'domain-binding-origin' => 'Kichwa cha Origin',
                ],

                'login-protection' => [
                    'title' => 'Ulinzi wa Kuingia',
                    'info' => 'Idadi ya majaribio yaliyoshindwa ya kuingia, misimbo isiyo sahihi ya hatua mbili na maombi ya nenosiri yanayoruhusiwa kabla mteja kulazimika kusubiri.',
                    'login-max-attempts' => 'Majaribio Yaliyoshindwa ya Kuingia Kabla ya Kufungiwa',
                    'login-max-attempts-info' => 'Kwa kila barua pepe na anwani ya IP. Kati ya 3 na 20. Kawaida ni 5.',
                    'login-lockout-seconds' => 'Muda wa Kufungiwa Kuingia (sekunde)',
                    'login-lockout-seconds-info' => 'Kati ya 60 na 3600. Kawaida ni 60.',
                    'two-factor-challenge-lifetime' => 'Muda wa Changamoto ya Hatua Mbili (dakika)',
                    'two-factor-challenge-lifetime-info' => 'Kati ya 1 na 15. Kawaida ni 5.',
                    'two-factor-max-failures' => 'Misimbo Isiyo Sahihi ya Hatua Mbili kwa Dakika',
                    'two-factor-max-failures-info' => 'Kwa kila msimamizi, katika changamoto zote. Kati ya 3 na 20. Kawaida ni 5.',
                    'password-requests-per-minute' => 'Maombi ya Nenosiri kwa Dakika',
                    'password-requests-per-minute-info' => 'Maombi ya nenosiri lililosahaulika na kuweka upya kwa kila anwani ya IP. Kati ya 1 na 20. Kawaida ni 5.',
                ],

                'retention' => [
                    'title' => 'Uhifadhi wa Data',
                    'info' => 'Muda ambao vipindi vilivyomalizika na historia ya ukaguzi wa API vinahifadhiwa.',
                    'session-prune-days' => 'Hifadhi Vipindi Vilivyomalizika (siku)',
                    'session-prune-days-info' => 'Vipindi vilivyobatilishwa au vilivyoisha muda hufutwa baada ya idadi hii ya siku. Kati ya 1 na 365. Kawaida ni 30.',
                    'audit-retention-days' => 'Hifadhi Historia ya Ukaguzi wa API (siku)',
                    'audit-retention-days-info' => 'Maingizo ya zamani hufutwa kila siku. Kati ya 0 na 3650. Tupu au 0 huyahifadhi milele.',
                ],
            ],

            'errors' => [
                'unauthenticated' => 'Hujathibitishwa.',
                'access-token-expired' => 'Muda wa tokeni ya ufikiaji umeisha. Ionyeshe upya ili kuendelea.',
                'api-token-expired' => 'Muda wa tokeni ya API umeisha.',
                'refresh-token-invalid' => 'Tokeni ya kuonyesha upya si sahihi au muda wake umeisha. Tafadhali ingia tena.',
                'api-token-revoked' => 'Tokeni ya API imebatilishwa.',
                'api-token-domain-mismatch' => 'Tokeni ya API haiwezi kutumika kutoka kikoa hiki.',
                'access-token-required' => 'Kitendo hiki kinahitaji tokeni ya ufikiaji ya kipindi cha kuingia; tokeni za API haziwezi kukitumia.',
                'two-factor-required' => 'Ingiza msimbo wa tarakimu 6 kutoka programu yako ya uthibitishaji, au mmoja wa misimbo yako ya akiba, ili kumaliza kuingia.',
                'too-many-login-attempts' => 'Majaribio mengi mno ya kuingia. Tafadhali jaribu tena baada ya sekunde :seconds.',
                'two-factor-challenge-invalid' => 'Changamoto ya hatua mbili si sahihi au muda wake umeisha. Tafadhali ingia tena.',
                'two-factor-attempts-exceeded' => 'Misimbo isiyo sahihi mingi mno. Tafadhali ingia tena.',
                'password-reset-token-invalid' => 'Tokeni hii ya kuweka upya nenosiri si sahihi au muda wake umeisha.',
                'too-many-password-requests' => 'Maombi ya nenosiri mengi mno. Tafadhali jaribu tena baada ya sekunde :seconds.',
                'rate-limit-exceeded' => 'Majaribio Mengi Mno.',
                'no-permission' => 'Huna ruhusa ya kusimamia vipindi vya API vya msimamizi.',
            ],

            'sessions' => [
                'logged-out' => 'Umeondoka.',
                'logged-out-all' => 'Umeondolewa kwenye vipindi vyote.',
                'not-found' => 'Kipindi hakijapatikana.',
                'revoked' => 'Kipindi kimebatilishwa.',
                'revoked-for-admin' => 'Vipindi vilivyobatilishwa: :count.',
            ],

            'password' => [
                'reset' => 'Nenosiri lako limewekwa upya. Tafadhali ingia tena.',
            ],
        ],

        'settings-api' => [
            'title' => 'API',
        ],

        'api-tokens' => [
            'menu' => [
                'title' => 'Tokeni za API',
            ],

            'acl' => [
                'title' => 'Tokeni za API',
                'create' => 'Unda',
                'delete' => 'Batilisha',
                'manage-others' => 'Simamia Tokeni za Wasimamizi Wengine',
            ],

            'index' => [
                'title' => 'Tokeni za API',
                'info' => 'Miunganisho ya seva kama vile mfumo wa ERP, PIM, ghala au uhasibu huthibitishwa kwa tokeni za API. Kila tokeni hutenda kama mtumiaji msimamizi mmoja mwenye ruhusa za wadhifa wa msimamizi huyo, na hufanya kazi tu kutoka kikoa ilichofungwa nacho.',
                'create-btn' => 'Unda Tokeni ya API',
            ],

            'create' => [
                'title' => 'Unda Tokeni ya API',
                'back-btn' => 'Rudi',
                'save-btn' => 'Unda Tokeni',
                'general' => 'Jumla',
                'expiry' => 'Kuisha Muda',
                'admin-info' => 'Tokeni hutenda kama mtumiaji msimamizi huyu na ina ruhusa za wadhifa wake haswa.',
                'domain-info' => 'Mwenyeji ambaye muunganisho hupiga simu kutoka kwake, kama vile erp.example.com. URL hupunguzwa hadi mwenyeji wake. Anwani za IP na wildcard hazikubaliki, na kikoa hakiwezi kubadilishwa baadaye.',
                'expires-on-date' => 'Inaisha muda tarehe fulani',
                'never-expires' => 'Haiishi muda kamwe',
                'no-expiry-warning' => 'Tokeni isiyoisha muda huendelea kufanya kazi hadi ibatilishwe. Ihifadhi mahali pa siri na uibatilishe mara tu isipohitajika tena.',
                'no-expiry-confirm' => 'Ninaelewa kwamba tokeni hii haiishi muda kamwe.',
                'no-admins' => 'Hakuna mtumiaji msimamizi unayeweza kumuundia tokeni ya API.',
            ],

            'view' => [
                'title' => 'Tokeni ya API',
                'back-btn' => 'Rudi',
                'save-btn' => 'Hifadhi',
                'revoke-btn' => 'Batilisha',
                'details' => 'Maelezo',
                'usage' => 'Matumizi',
                'token-once-title' => 'Nakili tokeni yako ya API sasa',
                'token-once-info' => 'Hii ndiyo mara pekee tokeni inaonyeshwa. Ihifadhi mahali pa siri; ikipotea, ibatilishe na uunde mpya.',
                'copy-btn' => 'Nakili',
                'copied' => 'Tokeni imenakiliwa.',
                'usage-info' => 'Itume kama tokeni ya Bearer katika kichwa cha Authorization cha maombi ya REST na GraphQL.',
                'not-yet' => 'Bado',
                'revoke-confirm' => 'Ubatilishe tokeni hii ya API? Muunganisho unaoitumia utaacha kufanya kazi mara moja.',
            ],

            'fields' => [
                'id' => 'ID',
                'name' => 'Jina',
                'admin' => 'Mtumiaji Msimamizi',
                'token' => 'Tokeni',
                'domain' => 'Kikoa',
                'expiry' => 'Kuisha Muda',
                'expires-at' => 'Inaisha Muda',
                'no-expiry-confirmation' => 'Uthibitisho wa kutoisha muda',
                'status' => 'Hali',
                'created-by' => 'Imeundwa Na',
                'created-at' => 'Iliundwa Tarehe',
                'last-used-at' => 'Ilitumika Mwisho',
                'last-ip-address' => 'Anwani ya IP ya Mwisho',
                'last-user-agent' => 'Wakala wa Mtumiaji wa Mwisho',
                'last-channel' => 'Chaneli ya Mwisho',
                'resolved-ips' => 'Anwani za IP Zilizotatuliwa',
                'resolved-at' => 'Ilitatuliwa Tarehe',
                'domain-mismatches' => 'Maombi Kutoka Vikoa Vingine',
                'last-domain-mismatch-at' => 'Ombi la Mwisho Kutoka Kikoa Kingine',
                'revoked-at' => 'Ilibatilishwa Tarehe',
                'revoked-by' => 'Imebatilishwa Na',
            ],

            'datagrid' => [
                'never' => 'Kamwe',
                'console' => 'Amri ya konsoli',
                'view' => 'Tazama',
                'revoke' => 'Batilisha',
            ],

            'status' => [
                'active' => 'Inatumika',
                'expired' => 'Imeisha Muda',
                'revoked' => 'Imebatilishwa',
            ],

            'channels' => [
                'rest' => 'REST',
                'graphql' => 'GraphQL',
            ],

            'messages' => [
                'created' => 'Tokeni ya API imeundwa.',
                'updated' => 'Tokeni ya API imesasishwa.',
                'revoked' => 'Tokeni ya API imebatilishwa.',
            ],

            'errors' => [
                'no-permission' => 'Huna ruhusa ya kusimamia tokeni za API.',
                'not-found' => 'Tokeni ya API haijapatikana.',
                'cannot-create-for-admin' => 'Huwezi kuunda tokeni ya API kwa mtumiaji msimamizi huyu: wadhifa wake una ruhusa ambazo wako hauna, au huenda huruhusiwi kusimamia tokeni za wasimamizi wengine.',
                'cannot-manage' => 'Huwezi kusimamia tokeni hii ya API.',
                'already-revoked' => 'Tokeni ya API tayari imebatilishwa.',
                'invalid-name' => 'Jina linahitajika na linaweza kuwa na herufi zisizozidi 100.',
                'invalid-domain' => 'Ingiza jina la kikoa kama vile erp.example.com. Anwani za IP na wildcard hazikubaliki.',
                'expiry-required' => 'Tokeni za API lazima ziwe na tarehe ya kuisha muda.',
                'expiry-in-past' => 'Tarehe ya kuisha muda lazima iwe ya wakati ujao.',
            ],
        ],

        'api-sessions' => [
            'menu' => [
                'title' => 'Vipindi vya API',
            ],

            'acl' => [
                'title' => 'Vipindi vya API',
                'delete' => 'Batilisha',
            ],

            'index' => [
                'title' => 'Vipindi vya API',
                'info' => 'Watumiaji wasimamizi walioingia kwenye API ya msimamizi kutoka programu kama vile za wavuti, simu, POS au kompyuta ya mezani. Kubatilisha kipindi huondoa kifaa hicho mara moja.',
            ],

            'fields' => [
                'id' => 'ID',
                'admin' => 'Mtumiaji Msimamizi',
                'device' => 'Kifaa',
                'client-type' => 'Aina ya Programu Mteja',
                'ip-address' => 'Anwani ya IP ya Kuingia',
                'user-agent' => 'Wakala wa Mtumiaji wa Kuingia',
                'last-ip-address' => 'Anwani ya IP ya Mwisho',
                'last-user-agent' => 'Wakala wa Mtumiaji wa Mwisho',
                'last-used-at' => 'Ilitumika Mwisho',
                'last-channel' => 'Chaneli ya Mwisho',
                'refresh-expires-at' => 'Uonyeshaji Upya Unaisha Muda',
                'expires-at' => 'Inaisha Muda',
                'status' => 'Hali',
                'created-at' => 'Aliingia Tarehe',
            ],

            'datagrid' => [
                'revoke' => 'Batilisha',
                'revoke-all' => 'Batilisha Vipindi Vyote vya Msimamizi Huyu',
            ],

            'client-types' => [
                'web' => 'Wavuti',
                'mobile' => 'Simu',
                'pos' => 'POS',
                'desktop' => 'Kompyuta ya Mezani',
                'other' => 'Nyingine',
            ],

            'errors' => [
                'not-active' => 'Kipindi hiki tayari kimebatilishwa au muda wake umeisha.',
            ],
        ],

        'api-audit' => [
            'menu' => [
                'title' => 'Ukaguzi wa API',
            ],

            'acl' => [
                'title' => 'Historia ya Mabadiliko ya API',
                'delete' => 'Futa Historia',
            ],

            'index' => [
                'title' => 'Historia ya Mabadiliko ya API',
                'info' => 'Kila uundaji, usasishaji na ufutaji uliofanywa kupitia API ya msimamizi, pamoja na aliyeufanya, tokeni iliyotumika, na kilichobadilika.',
                'cleanup-btn' => 'Futa kumbukumbu za zamani',
                'cleanup-days' => 'Futa kumbukumbu zenye umri unaozidi siku hizi',
                'cleanup-confirm' => 'Ufute historia yote ya zamani zaidi ya idadi ya siku iliyotolewa? Kitendo hiki hakiwezi kutenduliwa.',
            ],

            'view' => [
                'title' => 'Badiliko',
                'back-btn' => 'Rudi',
                'admin' => 'Msimamizi',
                'token' => 'Tokeni',
                'action' => 'Kitendo',
                'resource' => 'Rasilimali',
                'method' => 'Mbinu',
                'ip' => 'Anwani ya IP',
                'date' => 'Tarehe',
                'version' => 'Toleo',
                'url' => 'Kituo cha API',
                'request-details' => 'Maelezo ya Ombi',
                'changes' => 'Mabadiliko',
                'field' => 'Sehemu',
                'old' => 'Thamani ya zamani',
                'new' => 'Thamani mpya',
                'no-field-changes' => 'Hakuna mabadiliko ya kiwango cha sehemu yaliyorekodiwa kwa ingizo hili.',
                'same-request' => 'Mabadiliko mengine katika ombi hilo hilo',
                'version-chain' => 'Historia ya matoleo ya rekodi hii',
            ],

            'datagrid' => [
                'id' => 'ID',
                'date' => 'Tarehe',
                'admin' => 'Msimamizi',
                'token' => 'Tokeni',
                'token-kind' => 'Aina ya Tokeni',
                'channel' => 'Chaneli',
                'operation' => 'Operesheni',
                'resource' => 'Rasilimali',
                'method' => 'Mbinu',
                'ip' => 'IP',
                'view' => 'Tazama',
                'delete' => 'Futa',
            ],

            'events' => [
                'created' => 'Imeundwa',
                'updated' => 'Imesasishwa',
                'deleted' => 'Imefutwa',
            ],

            'token-kinds' => [
                'session' => 'Kipindi cha Kuingia',
                'api-token' => 'Tokeni ya API',
                'integration' => 'Tokeni ya Muunganisho (imeondolewa)',
                'customer-session' => 'Kipindi cha Kuingia cha Mteja',
            ],

            'channels' => [
                'rest' => 'REST',
                'graphql' => 'GraphQL',
                'panel' => 'Paneli ya Msimamizi',
                'cli' => 'Amri ya Konsoli',
            ],

            'deleted' => 'Rekodi :count za historia zimefutwa.',
            'cleanup-input-required' => 'Toa idadi ya siku au tarehe ya kusafisha.',
        ],

        'api-configuration' => [
            'title' => 'API',
            'info' => 'Mipangilio ya API ya Bagisto na moduli zake za msimamizi.',
        ],
    ],
];
