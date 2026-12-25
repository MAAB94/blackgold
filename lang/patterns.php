<?php

/*
| Phrases that contain numbers or dates. Each regex matches the whole English
| text; {1}, {2} insert the captured parts, {t2} inserts part 2 translated.
*/

return [
    '/^(\d+) vacanc(?:y|ies)$/' => ['ar' => '{1} شاغر', 'es' => '{1} vacantes', 'it' => '{1} posti', 'fr' => '{1} postes', 'de' => '{1} Stellen'],
    '/^Closes (.+)$/' => ['ar' => 'يُغلق في {1}', 'es' => 'Cierra el {1}', 'it' => 'Chiude il {1}', 'fr' => 'Clôture le {1}', 'de' => 'Endet am {1}'],
    '/^(\d+) of (\d+)$/' => ['ar' => '{1} من {2}', 'es' => '{1} de {2}', 'it' => '{1} di {2}', 'fr' => '{1} sur {2}', 'de' => '{1} von {2}'],
    '/^Go to slide (\d+): (.+)$/' => ['ar' => 'انتقل إلى الشريحة {1}: {t2}', 'es' => 'Ir a la diapositiva {1}: {t2}', 'it' => 'Vai alla slide {1}: {t2}', 'fr' => 'Aller à la diapositive {1} : {t2}', 'de' => 'Zu Folie {1}: {t2}'],
    '/^(\d+) roles$/' => ['ar' => '{1} وظيفة', 'es' => '{1} puestos', 'it' => '{1} ruoli', 'fr' => '{1} postes', 'de' => '{1} Positionen'],
    '/^(\d+) services?$/' => ['ar' => '{1} خدمات', 'es' => '{1} servicios', 'it' => '{1} servizi', 'fr' => '{1} services', 'de' => '{1} Leistungen'],
    '/^© (\d{4}) Black Gold Consultants\. All rights reserved\.$/' => ['ar' => '© {1} بلاك جولد للاستشارات. جميع الحقوق محفوظة.', 'es' => '© {1} Black Gold Consultants. Todos los derechos reservados.', 'it' => '© {1} Black Gold Consultants. Tutti i diritti riservati.', 'fr' => '© {1} Black Gold Consultants. Tous droits réservés.', 'de' => '© {1} Black Gold Consultants. Alle Rechte vorbehalten.'],
    '/^Request manpower for (.+)$/' => ['ar' => 'طلب قوى عاملة لـ{t1}', 'es' => 'Solicitar personal para {t1}', 'it' => 'Richiedi personale per {t1}', 'fr' => 'Demander du personnel pour : {t1}', 'de' => 'Personal anfragen für {t1}'],
    '/^(.+) · (Asia|Europe|Africa|Middle East|North America)$/' => ['ar' => '{t1} · {t2}', 'es' => '{t1} · {t2}', 'it' => '{t1} · {t2}', 'fr' => '{t1} · {t2}', 'de' => '{t1} · {t2}'],
    '/^(Pakistan|Qatar|Italy|Iraq|Libya|Canada|USA|Saudi Arabia|Germany|Belgium|Spain|Egypt|Sudan|UAE): (.+)$/' => ['ar' => '{t1}: {t2}', 'es' => '{t1}: {t2}', 'it' => '{t1}: {t2}', 'fr' => '{t1} : {t2}', 'de' => '{t1}: {t2}'],
];
