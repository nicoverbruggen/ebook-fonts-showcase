<?php
// Transcribe the source text unchanged. Keep provenance and reuse terms with it.
$readingSamples = [
    'warbreaker' => [
        'characterSet' => 'latin',
        'title' => 'Warbreaker',
        'author' => 'Brandon Sanderson',
        'chapter' => 'Prologue',
        'source' => 'https://www.brandonsanderson.com/blogs/blog/warbreaker-rights-explanation',
        'rights' => 'CC BY-NC-ND 3.0 US · Noncommercial use only',
        'rightsUrl' => 'https://creativecommons.org/licenses/by-nc-nd/3.0/us/',
        'html' => file_get_contents(APP_ROOT . '/public/assets/sample.html'),
    ],
    'alice' => [
        'characterSet' => 'latin',
        'title' => 'Alice’s Adventures in Wonderland',
        'author' => 'Lewis Carroll',
        'chapter' => 'Down the Rabbit-Hole',
        'source' => 'https://www.gutenberg.org/ebooks/11',
        'rights' => 'Public domain text',
        'rightsUrl' => 'https://www.gutenberg.org/ebooks/11',
        'paragraphs' => [
            'Alice was beginning to get very tired of sitting by her sister on the bank, and of having nothing to do: once or twice she had peeped into the book her sister was reading, but it had no pictures or conversations in it, “and what is the use of a book,” thought Alice “without pictures or conversations?”',
            'So she was considering in her own mind (as well as she could, for the hot day made her feel very sleepy and stupid), whether the pleasure of making a daisy-chain would be worth the trouble of getting up and picking the daisies, when suddenly a White Rabbit with pink eyes ran close by her.',
            'There was nothing so very remarkable in that; nor did Alice think it so very much out of the way to hear the Rabbit say to itself, “Oh dear! Oh dear! I shall be late!” (when she thought it over afterwards, it occurred to her that she ought to have wondered at this, but at the time it all seemed quite natural); but when the Rabbit actually took a watch out of its waistcoat-pocket, and looked at it, and then hurried on, Alice started to her feet, for it flashed across her mind that she had never before seen a rabbit with either a waistcoat-pocket, or a watch to take out of it, and burning with curiosity, she ran across the field after it, and fortunately was just in time to see it pop down a large rabbit-hole under the hedge.',
            'In another moment down went Alice after it, never once considering how in the world she was to get out again.',
            'The rabbit-hole went straight on like a tunnel for some way, and then dipped suddenly down, so suddenly that Alice had not a moment to think about stopping herself before she found herself falling down a very deep well.',
        ],
    ],
    'fairy-tale' => [
        'characterSet' => 'greek',
        'title' => 'Παραμύθι χωρίς όνομα',
        'author' => 'Penelope Delta',
        'chapter' => "A'. ΤΟ ΔΑΣΟΣ",
        'source' => 'https://www.gutenberg.org/ebooks/42962',
        'rights' => 'Public domain text',
        'rightsUrl' => 'https://www.gutenberg.org/ebooks/42962',
        'paragraphs' => [
            'Όταν κατάλαβε ο γερο-Βασιλιάς Συνετός πως μετρήθηκαν πια οι μέρες του, φώναξε το γιο του, το νέο Αστόχαστο, και του είπε:',
            '- Φθάνουν, γιε μου, τα παιχνίδια και οι διασκεδάσεις. Ήλθε η ώρα να παντρευθείς και να πάρεις στα χέρια σου την κυβέρνηση του Κράτους. Εγώ έφαγα το ψωμί μου. Εσύ κοίταξε να κυβερνήσεις σαν καλός βασιλιάς.',
            "Κι έστειλε τον αρχικαγκελάριό του στο γειτονικό βασίλειο, να ζητήσει την όμορφη Βασιλοπούλα Παλάβω, για τον Αστόχαστο, το γιο του Συνετού Α', Βασιλιά των Μοιρολατρών.",
            'Έγινε ο γάμος με χαρές και ξεφαντώματα, και λίγες μέρες αργότερα, αφού ευλόγησε τα παιδιά του, ο γερο-Συνετός τους άφησε χρόνια, και ο Αστόχαστος στέφθηκε Βασιλιάς.',
            'Όλα φαίνουνταν ρόδινα και ζηλευτά για το νέο ζευγάρι. Τα φλουριά ξεχειλούσαν από τα σεντούκια του γερο-Συνετού· κάστρα γερά και γεμάτα στρατιώτες τειχογύριζαν το βασίλειο· το λαμπρό παλάτι, χτισμένο ψηλά σ\' ένα κατάφυτο βουνό, δέσποζε τη χώρα όπου ζούσαν με άνεση οι πολίτες· δρόμοι φαρδείς και καλοστρωμένοι ένωναν το βασίλειο των Μοιρολατρών με όλα τα γειτονικά βασίλεια.',
            'Παντού χαρά και καλοπέραση.',
            'Και όπου γύριζε το μάτι του ο νέος βασιλιάς, από πάνω από τον ψηλό πύργο του παλατιού του, έβλεπε απέραντα χωράφια σπαρμένα, ρεματιές και λαγκάδια κατάφυτα, χώρες και χωριά με παστρικά όμορφα σπιτάκια, βουνά δασωμένα και λιβάδια καταπράσινα. Αμέτρητες αγελάδες έβοσκαν συντροφικά με κοπάδια αρνιά και κατσίκες. Και σα μερμήγκια δούλευαν οι χωρικοί τη γη, άρμεγαν τις αγελάδες, κούρευαν τα πρόβατα και μετέφερναν γεννήματα και καρπούς στη χώρα, όπου τα πουλούσαν.',
        ],
    ],
    'kashtanka' => [
        'characterSet' => 'cyrillic',
        'title' => 'Каштанка',
        'author' => 'Anton Chekhov',
        'chapter' => 'Дурное поведение',
        'source' => 'https://ilibrary.ru/text/1146/p.1/index.html',
        'rights' => 'Public domain text',
        'rightsUrl' => 'https://ilibrary.ru/text/1146/p.1/index.html',
        'paragraphs' => [
            'Молодая рыжая собака — помесь такса с дворняжкой — очень похожая мордой на лисицу, бегала взад и вперед по тротуару и беспокойно оглядывалась по сторонам. Изредка она останавливалась и, плача, приподнимая то одну озябшую лапу, то другую, старалась дать себе отчет: как это могло случиться, что она заблудилась? Она отлично помнила, как она провела день и как в конце концов попала на этот незнакомый тротуар.',
            'День начался с того, что ее хозяин, столяр Лука Александрыч, надел шапку, взял под мышку какую-то деревянную штуку, завернутую в красный платок, и крикнул: — Каштанка, пойдем! Услыхав свое имя, помесь такса с дворняжкой вышла из-под верстака, где она спала на стружках, сладко потянулась и побежала за хозяином. Заказчики Луки Александрыча жили ужасно далеко, так что, прежде чем дойти до каждого из них, столяр должен был по нескольку раз заходить в трактир и подкрепляться.',
            'Каштанка помнила, что по дороге она вела себя крайне неприлично. От радости, что ее взяли гулять, она прыгала, бросалась с лаем на вагоны конно-железки, забегала во дворы и гонялась за собаками. Столяр то и дело терял ее из виду, останавливался и сердито кричал на нее. Раз даже он с выражением алчности на лице забрал в кулак ее лисье ухо, потрепал и проговорил с расстановкой: — Чтоб... ты... из...дох...ла, холера!',
            'Побывав у заказчиков, Лука Александрыч зашел на минутку к сестре, у которой пил и закусывал; от сестры пошел он к знакомому переплетчику, от переплетчика в трактир, из трактира к куму и т. д. Одним словом, когда Каштанка попала на незнакомый тротуар, то уже вечерело и столяр был пьян, как сапожник.',
        ],
    ],
    'intermezzo' => [
        'characterSet' => 'ukrainian',
        'title' => 'Intermezzo',
        'author' => 'Mykhailo Kotsiubynsky',
        'chapter' => 'Уривок',
        'source' => 'https://uk.wikisource.org/wiki/Твори_(Коцюбинський,_1955)/2/Intermezzo',
        'rights' => 'Public domain text',
        'rightsUrl' => 'https://uk.wikisource.org/wiki/Автор:Михайло_Коцюбинський',
        'paragraphs' => [
            'Мої дні течуть тепер серед степу, серед долини, налитої зеленим хлібом. Безконечні стежки, скриті, інтимні, наче для самих близьких, водять мене по нивах, а ниви котять та й котять зелені хвилі і хлюпають ними аж в краї неба. Я тепер маю окремий світ, він наче перлова скойка: стулились краями дві половини — одна зелена, друга блакитна — й замкнули у собі сонце, немов перлину. А я там хожу і шукаю спокою. Йду. Невідступно за мною летить хмарка дрібненьких мушок.',
            'Можу подумать, що я планета, яка посувається разом із сателітами. Бачу, як синє небо надвоє розтяли чорні дихаючі крила ворони. І від того — синіше небо, чорніші крила.',
            'На небі сонце — серед нив я. Більше нікого. Йду. Гладжу рукою соболину шерсть ячменів, шовк колосистої хвилі. Вітер набива мені вуха шматками згуків, покошланим шумом. Такий він гарячий, такий нетерплячий, що аж киплять від нього срібноволосі вівса. Йду далі — киплять.',
        ],
    ],
    'safiah' => [
        'characterSet' => 'hebrew',
        'title' => 'סָפִיחַ',
        'author' => 'Haim Nahman Bialik',
        'chapter' => 'כפר מולדתי וחלומי',
        'source' => 'https://benyehuda.org/read/6377',
        'rights' => 'Public domain text',
        'rightsUrl' => 'https://benyehuda.org/read/6377',
        'paragraphs' => [
            'כמה תקופות קַיִץ וחֹרף עברו עלי משעה שנגליתי לנפשי בכפר מולדתי עד אותה שעה שיצאנו משם, אני וּבית אבי, לגור בפרבר של העיר הקרובה – איני זוכר. תינוק מוּטל באשפה הייתי, עוד לא מָלאוּ לי, כמדומה, חמש שנים תמימות, וּמה סדר זמנים יש לתינוק? ודאי גם בכפר מולדתי לא נשתנו עלי סדרי בראשית: תקופה באה וּתקופה יצאה בשעתה והעולם כמנהגו נהג.',
            'אבל אותו העולם הראשון, הקדמוני, שהוצאתיו עִמִּי מן הכפר וַעֲדַיִן הוא כמוס עִמָּדִי במדור מיוחד לו בּגִנזי לבי – אותו העולם המשונה, הפלאי, היחידי, – הוא, כמדומה, שלא ידע חֹרף וּסתיו מימיו. כל הכפר של אותם הימים, לכל מְלֹא עינַי, כֻּלּוֹ עשׂוּי מסכת אחת שלמה – קַיִץ טהור כֻּלּוֹ. השמים – שמי קיץ, והאָרץ – אֶרץ קיץ. הצמח והחי – כֻּלם קיץ; ואף פֵיגֶלֶה, פיגלה בת גילי וַחֲבֶרְתִּי האחת בכל הכפר – אף היא כֻּלָּהּ קיץ.',
            'איני מוצא בו אלא יום ברזל אחד של חֹרף, כֻּלּוֹ מִקשַׁת קרח וּכפוֹר, שעומד אכזרי ונזעם כלסטים מזוּין בקרדוּמוֹ מן הצד, וסמוך לו מושלך ברפש כפגר מובס יום סגריר יחידי נמק ברעתו ודולף מתוגה. אך אלה אינם בלתי־אם יוצאי דופן. פסֹלת. העולם בטָהֳרתו, זה שמתפשט והולך מן העשב אשר בקיר ביתנו הקטן עד החורשה הירוקה החוסמת את העין בקצה הכפר – עולם זה כֻּלּוֹ קיץ.',
            'על יריעה זו, שכֻּלָּהּ תכלת רקיע וִירַק דשא, רקומים עתה לפָנַי כל מראות עולמי של הימים הראשונים ההם, מראות פלאים מראות שאננים וקלים כערפלי טֹהַר, חֶצְיָם חידות וחציָם חלומות – וּבכל זֹאת אין בהירים וּברורים כמוהם ואין מציאות כמציאותם. הם הם מראות שתִיָּה לנפשי, צורות יסוד, שנִתְּנוּ לי משמים חִנם, נִדבת אלֹהים וחסדו, עקב רֹךְ שָנַי וקֹצר ידי ועֵקב אֵלֶם שׂפתַי וכליון לבבי. רך וקטן ועזוב לנפשי הייתי; לא ידעתי לשאול עוד וּקרוא דבר בשמו, ואיש אין על ידי לפתוח פי וּלהעיר רוחי.',
        ],
    ],
];

foreach ($readingSamples as &$sample) {
    if (isset($sample['paragraphs'])) {
        $sample['html'] = '<h3 class="chapter-title">' . htmlspecialchars($sample['chapter']) . '</h3>';
        foreach ($sample['paragraphs'] as $paragraph) {
            $sample['html'] .= '<p>' . htmlspecialchars($paragraph) . '</p>';
        }
        unset($sample['paragraphs']);
    }
}
unset($sample);
