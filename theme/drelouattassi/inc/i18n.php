<?php
/**
 * Dictionnaire des libellés du thème (FR / AR).
 * Les textes arabes sont à faire relire.
 */
defined( 'ABSPATH' ) || exit;

function dro_strings() {
	static $s = null;
	if ( null !== $s ) {
		return $s;
	}
	$s = array(
		// Identité.
		'doctor'          => array( 'Dr Narjis El Ouattassi', 'الدكتورة نرجس الوطاسي' ),
		'tagline'         => array( 'Ophtalmologue, Rabat', 'طبيبة العيون، الرباط' ),
		'centre'          => array( "Centre d'Ophtalmologie El Menzeh", 'مركز طب وجراحة العيون المنزه' ),
		// Navigation.
		'nav_soins'       => array( 'Soins', 'العلاجات' ),
		'nav_enfants'     => array( 'Enfants', 'الأطفال' ),
		'nav_consult'     => array( 'Consultation', 'الاستشارة' ),
		'nav_cabinet'     => array( 'Le cabinet', 'العيادة' ),
		'nav_contact'     => array( 'Contact', 'اتصل بنا' ),
		'menu'            => array( 'Menu', 'القائمة' ),
		'close'           => array( 'Fermer', 'إغلاق' ),
		'skip'            => array( 'Aller au contenu', 'الانتقال إلى المحتوى' ),
		'main_nav'        => array( 'Navigation principale', 'القائمة الرئيسية' ),
		// Hero (échelle d'acuité).
		'chart_1'         => array( 'Voir net', 'رؤية واضحة' ),
		'chart_2'         => array( 'à tout âge', 'في كل الأعمار' ),
		'chart_3'         => array( 'Adultes et enfants', 'للكبار والأطفال' ),
		'chart_4'         => array( 'Hay El Menzeh, Rabat', 'حي المنزه، الرباط' ),
		'chart_5'         => array( 'Cataracte, glaucome, rétine, lunettes et lentilles', 'الساد، الزرق، الشبكية، النظارات والعدسات' ),
		'chart_6'         => array( 'Si vous lisez cette ligne, votre vue va bien. Sinon, appelez-nous.', 'إذا قرأت هذا السطر فبصرك بخير، وإلا فاتصل بنا.' ),
		'call_number'     => array( 'Appeler le %s', 'اتصل بالرقم %s' ),
		'whatsapp_write'  => array( 'Écrire sur WhatsApp', 'راسلنا عبر واتساب' ),
		'open_until'      => array( "Ouvert aujourd'hui jusqu'à %s", 'مفتوح اليوم حتى %s' ),
		'opens_at'        => array( 'Ouvre %1$s à %2$s', 'يفتح %1$s على الساعة %2$s' ),
		'closed_now'      => array( 'Fermé pour le moment', 'مغلق حاليًا' ),
		'today'           => array( "aujourd'hui", 'اليوم' ),
		'tomorrow'        => array( 'demain', 'غدًا' ),
		'rating'          => array( '%1$s sur 5, %2$s avis Google', '%1$s من 5، %2$s تقييمًا على Google' ),
		// Soins.
		'soins_title'     => array( 'Ce que nous soignons', 'ما نعالجه' ),
		'soins_intro'     => array( "Chaque page explique la maladie, l'examen et le traitement avec des mots simples, pour arriver à la consultation en sachant à quoi s'attendre.", 'كل صفحة تشرح المرض والفحص والعلاج بكلمات بسيطة، لتأتي إلى الاستشارة وأنت تعرف ما ينتظرك.' ),
		'soins_all'       => array( 'Tous les soins', 'كل العلاجات' ),
		'before'          => array( 'Avant', 'قبل' ),
		'day_of'          => array( 'Le jour J', 'يوم الإجراء' ),
		'after'           => array( 'Après', 'بعد' ),
		'back_soins'      => array( 'Retour aux soins', 'العودة إلى العلاجات' ),
		'other_soins'     => array( 'Autres soins', 'علاجات أخرى' ),
		'info_note'       => array( "Ces informations ne remplacent pas une consultation. Pour une gêne brutale, une baisse de vue soudaine ou un œil rouge et douloureux, consultez sans attendre.", 'هذه المعلومات لا تغني عن الاستشارة. في حالة انزعاج مفاجئ أو نقص مفاجئ في البصر أو عين حمراء مؤلمة، استشر الطبيب دون تأخير.' ),
		// Enfants.
		'kids_title'      => array( "Un enfant ne dit pas qu'il voit mal.", 'الطفل لا يقول إنه لا يرى جيدًا.' ),
		'kids_text'       => array( "Près d'un enfant sur cinq en âge scolaire a un trouble de la vue. Certains ne se corrigent que pendant l'enfance : mieux vaut consulter avant les premiers signes, puis chaque année jusqu'à 14 ans.", 'طفل من كل خمسة في سن الدراسة يعاني من مشكل في البصر، وبعضها لا يُصحَّح إلا في الطفولة. الأفضل استشارة الطبيب قبل ظهور العلامات، ثم كل سنة حتى سن الرابعة عشرة.' ),
		'kids_signs'      => array( 'À surveiller : il rapproche son livre, plisse les yeux, penche la tête, se plaint de maux de tête, ou un œil dévie.', 'انتبهوا إذا كان يقرّب الكتاب، يضيّق عينيه، يميل رأسه، يشتكي من الصداع، أو تنحرف إحدى عينيه.' ),
		'kids_link'       => array( 'Le calendrier des visites de 0 à 14 ans', 'مواعيد الزيارات من 0 إلى 14 سنة' ),
		// Consultation.
		'consult_title'   => array( 'Comment se passe la consultation', 'كيف تجري الاستشارة' ),
		'consult_intro'   => array( 'Environ trente minutes. Prévoyez vos lunettes actuelles, vos ordonnances et la liste de vos médicaments. Si une dilatation est nécessaire, ne conduisez pas en repartant.', 'حوالي ثلاثين دقيقة. أحضر نظاراتك الحالية ووصفاتك ولائحة أدويتك. إذا تطلّب الفحص توسيع الحدقة، لا تقد السيارة بعد الخروج.' ),
		'step1_t'         => array( "L'échange", 'الحوار' ),
		'step1_d'         => array( 'Vos antécédents, ceux de votre famille et ce qui vous amène.', 'سوابقك وسوابق العائلة وسبب الزيارة.' ),
		'step2_t'         => array( 'La mesure de la vue', 'قياس البصر' ),
		'step2_d'         => array( 'Réfractomètre automatique puis essai de verres, de loin et de près.', 'جهاز قياس الانكسار ثم تجربة العدسات، من بعيد ومن قريب.' ),
		'step3_t'         => array( "L'examen de l'œil", 'فحص العين' ),
		'step3_d'         => array( "Lampe à fente, mesure de la pression de l'œil, fond d'œil.", 'المصباح الشقي، قياس ضغط العين، فحص قاع العين.' ),
		'step4_t'         => array( 'Le traitement', 'العلاج' ),
		'step4_d'         => array( 'Lunettes ou lentilles, médicaments, examens complémentaires ou chirurgie si besoin.', 'نظارات أو عدسات، أدوية، فحوص تكميلية أو جراحة عند الحاجة.' ),
		// Docteure / cabinet.
		'doctor_bio'      => array( "Diplômée des facultés de médecine de Rabat et de Paris, elle a longtemps exercé au service d'ophtalmologie de l'hôpital militaire Mohammed V de Rabat, en médecine et en chirurgie de l'œil. Elle reçoit aujourd'hui adultes et enfants au Centre d'Ophtalmologie El Menzeh, au rez-de-chaussée du Centre Médical El Menzeh, où consulte aussi le Dr A. El Akkaoui.", 'خريجة كليتي الطب بالرباط وباريس، اشتغلت طويلًا بمصلحة طب العيون بالمستشفى العسكري محمد الخامس بالرباط، في طب وجراحة العين. تستقبل اليوم الكبار والأطفال بمركز طب وجراحة العيون المنزه، في الطابق الأرضي للمركز الطبي المنزه، حيث يعمل أيضًا الدكتور أ. العكاوي.' ),
		'enseigne_alt'    => array( "Logo du Centre d'Ophtalmologie El Menzeh au nom de la Dr Narjis El Ouattassi", 'شعار مركز طب وجراحة العيون المنزه باسم الدكتورة نرجس الوطاسي' ),
		'facade_alt'      => array( "Façade turquoise du Centre d'Ophtalmologie El Menzeh, avenue des FAR", 'واجهة مركز طب وجراحة العيون المنزه، شارع القوات المسلحة الملكية' ),
		'accueil_alt'     => array( "Accueil du centre", 'استقبال المركز' ),
		'attente_alt'     => array( "Salle d'attente", 'قاعة الانتظار' ),
		'equip_alt'       => array( "Lampe à fente et appareils d'exploration", 'المصباح الشقي وأجهزة الفحص' ),
		// Contact.
		'rdv_title'       => array( 'Prendre rendez-vous', 'أخذ موعد' ),
		'hours'           => array( 'Horaires', 'أوقات العمل' ),
		'closed'          => array( 'Fermé', 'مغلق' ),
		'and'             => array( 'et', 'و' ),
		'directions'      => array( "Ouvrir l'itinéraire", 'فتح المسار' ),
		'map_load'        => array( 'Afficher la carte Google', 'عرض خريطة Google' ),
		'map_note'        => array( 'La carte est chargée depuis Google uniquement si vous cliquez.', 'لا يتم تحميل الخريطة من Google إلا إذا نقرت.' ),
		'call'            => array( 'Appeler', 'اتصل' ),
		'whatsapp'        => array( 'WhatsApp', 'واتساب' ),
		'video_load'      => array( 'Lire la vidéo (YouTube)', 'تشغيل الفيديو (يوتيوب)' ),
		// Pied de page.
		'legal'           => array( 'Mentions légales', 'إشعار قانوني' ),
		'privacy'         => array( 'Confidentialité', 'الخصوصية' ),
		'not_found'       => array( 'Cette page est introuvable.', 'هذه الصفحة غير موجودة.' ),
		'home'            => array( "Retour à l'accueil", 'العودة إلى الصفحة الرئيسية' ),
		// Jours.
		'day_1'           => array( 'Lundi', 'الإثنين' ),
		'day_2'           => array( 'Mardi', 'الثلاثاء' ),
		'day_3'           => array( 'Mercredi', 'الأربعاء' ),
		'day_4'           => array( 'Jeudi', 'الخميس' ),
		'day_5'           => array( 'Vendredi', 'الجمعة' ),
		'day_6'           => array( 'Samedi', 'السبت' ),
		'day_7'           => array( 'Dimanche', 'الأحد' ),
		'to'              => array( 'à', 'إلى' ),
	);
	return $s;
}

/**
 * Retourne le libellé dans la langue courante.
 */
function t( $key ) {
	$s = dro_strings();
	if ( ! isset( $s[ $key ] ) ) {
		return $key;
	}
	return 'ar' === dro_lang() ? $s[ $key ][1] : $s[ $key ][0];
}

/** Affiche un libellé échappé. */
function te( $key ) {
	echo esc_html( t( $key ) );
}
