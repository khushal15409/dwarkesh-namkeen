/* =====================================================================
   Centralised translations: each key => [ગુજરાતી, English, हिंदी]
   Use  data-i18n="key"  (text)  data-i18n-ph="key" (placeholder)
        data-i18n-aria="key" (aria-label/title)   or  I18N.t('key', {param})
   Default language = Gujarati. Choice is saved in localStorage (dn_lang).
   ===================================================================== */
(function () {
  var LANGS = ['gu', 'en', 'hi'];
  var D = {
    /* ---- brand / top bar ---- */
    'brand': ['દ્વારકેશ નમકીન', 'Dwarkesh Namkeen', 'द्वारकेश नमकीन'],
    'top.delivery': ['સુરત શહેરમાં ઝડપી ડિલિવરી', 'Fast delivery in Surat city', 'सूरत शहर में तेज़ डिलिवरी'],
    'top.min': ['₹{min} ન્યૂનતમ ઓર્ડર', '₹{min} minimum order', '₹{min} न्यूनतम ऑर्डर'],
    'top.fresh': ['તાજું, કરકરું અને સ્વાદિષ્ટ નમકીન', 'Fresh, crunchy & tasty namkeen', 'ताज़ा, कुरकुरा और स्वादिष्ट नमकीन'],
    'top.call': ['સંપર્ક', 'Call', 'संपर्क'],
    'lang.label': ['ભાષા', 'Language', 'भाषा'],
    'soon': ['ટૂંક સમયમાં ઉપલબ્ધ', 'Coming soon', 'जल्द उपलब्ध'],

    /* ---- navigation ---- */
    'nav.home': ['હોમ', 'Home', 'होम'],
    'nav.all': ['બધી કેટેગરી', 'All Categories', 'सभी श्रेणियाँ'],
    'nav.cats': ['કેટેગરી', 'Categories', 'श्रेणियाँ'],
    'nav.offers': ['ઓફર્સ', 'Offers', 'ऑफ़र्स'],
    'nav.pages': ['પેજ', 'Pages', 'पेज'],
    'nav.menu': ['કેટેગરી મેનુ', 'Category Menu', 'श्रेणी मेनू'],
    'nav.about': ['અમારા વિશે', 'About Us', 'हमारे बारे में'],
    'nav.shop': ['શોપ', 'Shop', 'शॉप'],
    'nav.cart': ['કાર્ટ', 'Cart', 'कार्ट'],
    'nav.checkout': ['ચેકઆઉટ', 'Checkout', 'चेकआउट'],
    'nav.blog': ['બ્લોગ', 'Blog', 'ब्लॉग'],
    'nav.contact': ['સંપર્ક', 'Contact', 'संपर्क'],
    'nav.account': ['મારું ખાતું', 'My Account', 'मेरा खाता'],
    'nav.wishlist': ['વિશલિસ્ટ', 'Wishlist', 'विशलिस्ट'],
    'nav.more': ['ખાખરા · પાપડ · વેફર્સ', 'Khakhra · Papad · Wafers', 'खाखरा · पापड़ · वेफर्स'],
    'nav.sweets': ['મીઠાઈ & ડ્રાયફ્રૂટ્સ', 'Sweets & Dry Fruits', 'मिठाई और ड्राइफ्रूट्स'],

    /* ---- categories ---- */
    'cat.sev': ['સેવ', 'Sev', 'सेव'],
    'cat.gathiya': ['ગાંઠિયા', 'Gathiya', 'गाठिया'],
    'cat.chevdo': ['ચેવડો', 'Chevdo', 'चिवड़ा'],
    'cat.mix': ['મિક્સ નમકીન', 'Mix Namkeen', 'मिक्स नमकीन'],
    'cat.farsan': ['ફરસાણ', 'Farsan', 'फरसाण'],
    'cat.chakri': ['ચકરી', 'Chakri', 'चकरी'],
    'cat.khakhra': ['ખાખરા', 'Khakhra', 'खाखरा'],
    'cat.papad': ['પાપડ', 'Papad', 'पापड़'],
    'cat.mithai': ['મીઠાઈ', 'Sweets', 'मिठाई'],
    'cat.dryfruits': ['ડ્રાયફ્રૂટ્સ', 'Dry Fruits', 'ड्राइफ्रूट्स'],
    'cat.wafers': ['વેફર્સ', 'Wafers', 'वेफर्स'],
    'cat.giftpack': ['ગિફ્ટ પેક', 'Gift Packs', 'गिफ्ट पैक'],

    /* ---- header / search ---- */
    'search.ph': ['તમને જે નમકીન જોઈએ તે શોધો…', 'Search the namkeen you want…', 'जो नमकीन चाहिए वो खोजें…'],
    'search.all': ['બધી કેટેગરી', 'All Categories', 'सभी श्रेणियाँ'],
    'search.btn': ['શોધો', 'Search', 'खोजें'],
    'aria.menu': ['મેનુ ખોલો', 'Open menu', 'मेनू खोलें'],
    'aria.close': ['બંધ કરો', 'Close', 'बंद करें'],
    'aria.cart': ['કાર્ટ', 'Cart', 'कार्ट'],

    /* ---- hero ---- */
    'hero.title': ['સુરતનો અસલ અને વિશ્વાસપાત્ર નમકીન સ્વાદ!', 'Surat\'s authentic and trusted namkeen taste!', 'सूरत का असली और भरोसेमंद नमकीन स्वाद!'],
    'hero.sub': ['દરેક પ્રસંગે સ્વાદનો નવો અનુભવ – તાજું અને સ્વાદિષ્ટ નમકીન.', 'A new taste experience for every occasion – fresh and tasty namkeen.', 'हर अवसर पर स्वाद का नया अनुभव – ताज़ा और स्वादिष्ट नमकीन।'],
    'hero.cta': ['હમણાં ખરીદો', 'Shop Now', 'अभी खरीदें'],
    'hero.cta2': ['અમારા વિશે', 'About Us', 'हमारे बारे में'],
    'hero.s1': ['પ્રોડક્ટ્સ', 'Products', 'प्रोडक्ट्स'],
    'hero.s2': ['કેટેગરી', 'Categories', 'श्रेणियाँ'],
    'hero.s3': ['ન્યૂનતમ ઓર્ડર', 'Minimum order', 'न्यूनतम ऑर्डर'],
    'hero.f1': ['તાજું અને સ્વાદિષ્ટ', 'Fresh & tasty', 'ताज़ा और स्वादिष्ट'],
    'hero.f1d': ['તાજગી અને સ્વાદથી ભરપૂર નમકીન.', 'Namkeen full of freshness and flavour.', 'ताज़गी और स्वाद से भरपूर नमकीन।'],
    'hero.f2': ['ગુણવત્તાયુક્ત નમકીન', 'Quality namkeen', 'गुणवत्तायुक्त नमकीन'],
    'hero.f2d': ['ગુણવત્તા પર ખાસ ધ્યાન.', 'Special focus on quality.', 'गुणवत्ता पर विशेष ध्यान।'],
    'hero.f3': ['સુરત શહેરમાં ડિલિવરી', 'Delivery in Surat', 'सूरत शहर में डिलिवरी'],
    'hero.f3d': ['સુરતના સેવાયોગ્ય વિસ્તારોમાં ઘર સુધી.', 'To your door in serviceable Surat areas.', 'सूरत के सेवा क्षेत्रों में घर तक।'],

    /* ---- sections ---- */
    'sec.category': ['કેટેગરી', 'Category', 'श्रेणी'],
    'sec.best': ['સૌથી વધુ વેચાતા પ્રોડક્ટ્સ', 'Best selling products', 'सबसे ज़्यादा बिकने वाले प्रोडक्ट्स'],
    'sec.featured': ['ફીચર્ડ પ્રોડક્ટ્સ', 'Featured products', 'फ़ीचर्ड प्रोडक्ट्स'],
    'sec.popular': ['સૌથી લોકપ્રિય પ્રોડક્ટ્સ', 'Most popular products', 'सबसे लोकप्रिय प्रोडक्ट्स'],
    'sec.fresh': ['નવા આવેલા', 'Just arrived', 'नए आए'],
    'sec.blog': ['તાજેતરનો બ્લોગ', 'Our recent blog', 'हाल का ब्लॉग'],
    'sec.related': ['સંબંધિત પ્રોડક્ટ્સ', 'Related products', 'संबंधित प्रोडक्ट्स'],
    'sec.pop': ['લોકો આ પણ શોધે છે', 'People are also looking for', 'लोग यह भी खोजते हैं'],
    'view.all': ['બધા જુઓ', 'View All', 'सभी देखें'],
    'read.more': ['વધુ વાંચો', 'Read more', 'और पढ़ें'],
    'promo.1': ['સ્પેશિયલ નમકીન કલેક્શન', 'Special Namkeen Collection', 'स्पेशल नमकीन कलेक्शन'],
    'promo.1d': ['સુરતી સેવ, ગાંઠિયા, ચેવડો અને ઘણું બધું – દરેક સ્વાદ માટે ખાસ પસંદગી, રોજ તાજું બનાવેલું.', 'Surti sev, gathiya, chevdo and more – a special pick for every taste, made fresh every day.', 'सूरती सेव, गाठिया, चिवड़ा और भी बहुत कुछ – हर स्वाद के लिए ख़ास चुनाव, रोज़ ताज़ा बना।'],
    'promo.2': ['ફેમિલી કોમ્બો પેક', 'Family Combo Pack', 'फैमिली कॉम्बो पैक'],
    'promo.2d': ['આખા પરિવારના મનપસંદ નમકીન એક જ પેકમાં – ભેટ આપવા માટે પણ પરફેક્ટ.', 'Everyone\'s favourite namkeen in one pack – perfect for gifting too.', 'पूरे परिवार के पसंदीदा नमकीन एक ही पैक में – तोहफ़े के लिए भी परफेक्ट।'],
    'promo.3': ['ફેસ્ટિવલ સ્પેશિયલ ઓફર્સ', 'Festival Special Offers', 'फेस्टिवल स्पेशल ऑफ़र्स'],
    'promo.3d': ['ચકરી, ફરસી પૂરી અને ખાસ ગિફ્ટ પેક પર તહેવારની ખાસ છૂટ.', 'Festive discounts on chakri, farsi puri and special gift packs.', 'चकरी, फरसी पूरी और ख़ास गिफ्ट पैक पर त्योहारी छूट।'],
    'promo.1e': ['બેસ્ટ સેલર', 'Best Seller', 'बेस्ट सेलर'],
    'promo.2e': ['ગિફ્ટ પેક', 'Gift Pack', 'गिफ्ट पैक'],
    'promo.3e': ['મર્યાદિત સમયની ઓફર', 'Limited Time Offer', 'सीमित समय ऑफ़र'],
    'promo.p1': ['રોજ તાજું બનાવેલું', 'Made fresh daily', 'रोज़ ताज़ा बना'],
    'promo.p2': ['શુદ્ધ તેલ અને મસાલા', 'Pure oil & spices', 'शुद्ध तेल और मसाले'],
    'promo.p3': ['સ્વચ્છ પેકિંગ', 'Hygienic packing', 'साफ़-सुथरी पैकिंग'],
    'shop.now': ['હમણાં ખરીદો', 'Shop Now', 'अभी खरीदें'],

    /* ---- newsletter ---- */
    'nl.title': ['દ્વારકેશ નમકીન સાથે સ્વાદની દુનિયામાં જોડાઓ!', 'Join the world of taste with Dwarkesh Namkeen!', 'द्वारकेश नमकीन के साथ स्वाद की दुनिया से जुड़ें!'],
    'nl.sub': ['નવા પ્રોડક્ટ્સ અને ઓફર્સની માહિતી મેળવવા સબ્સ્ક્રાઇબ કરો.', 'Subscribe to get news of new products and offers.', 'नए प्रोडक्ट्स और ऑफ़र्स की जानकारी पाने के लिए सब्सक्राइब करें।'],
    'nl.name': ['તમારું નામ', 'Your name', 'आपका नाम'],
    'nl.email': ['ઈમેઈલ એડ્રેસ', 'Email address', 'ईमेल पता'],
    'nl.btn': ['સબ્સ્ક્રાઇબ કરો', 'Subscribe', 'सब्सक्राइब करें'],
    'nl.ok': ['આભાર! તમારી નોંધણી આ ઉપકરણ પર સેવ થઈ છે. (ડેમો: સર્વર કનેક્ટ થયા પછી જ ઈમેઈલ ખરેખર સેવ થશે.)', 'Thank you! Saved on this device only. (Demo: emails will really be stored once a server is connected.)', 'धन्यवाद! यह इस डिवाइस पर सेव हुआ। (डेमो: सर्वर जुड़ने के बाद ही ईमेल वास्तव में सेव होगा।)'],
    'nl.err': ['કૃપા કરીને સાચું ઈમેઈલ લખો.', 'Please enter a valid email.', 'कृपया सही ईमेल लिखें।'],
    'nl.eyebrow': ['ન્યૂઝલેટર', 'Newsletter', 'न्यूज़लेटर'],
    'nl.p1': ['ખાસ ઓફર્સ સૌથી પહેલા', 'Exclusive offers first', 'ख़ास ऑफ़र्स सबसे पहले'],
    'nl.p2': ['નવા પ્રોડક્ટ્સની જાણકારી', 'New product updates', 'नए प्रोडक्ट्स की जानकारी'],
    'nl.p3': ['તહેવારની ખાસ ડીલ્સ', 'Festive special deals', 'त्योहारी ख़ास डील्स'],
    'nl.note': ['અમે ક્યારેય સ્પામ નથી મોકલતા. ગમે ત્યારે અનસબ્સ્ક્રાઇબ કરી શકો છો.', 'We never send spam. Unsubscribe anytime.', 'हम कभी स्पैम नहीं भेजते। कभी भी अनसब्सक्राइब करें।'],

    /* ---- app / whatsapp ---- */
    'app.title': ['હવે Dwarkesh Namkeen સાથે ઓનલાઈન શોપિંગ કરો!', 'Shop online with Dwarkesh Namkeen now!', 'अब Dwarkesh Namkeen के साथ ऑनलाइन शॉपिंग करें!'],
    'app.sub': ['ઓનલાઈન ઓર્ડર – સરળ, ઝડપી અને વિશ્વસનીય', 'Online orders – easy, fast and reliable', 'ऑनलाइन ऑर्डर – आसान, तेज़ और भरोसेमंद'],
    'app.wa': ['WhatsApp પર ઓર્ડર કરો', 'Order on WhatsApp', 'WhatsApp पर ऑर्डर करें'],
    'app.shop': ['ઓનલાઈન શોપ ખોલો', 'Open online shop', 'ऑनलाइन शॉप खोलें'],

    /* ---- benefits ---- */
    'ben.1': ['સુરત શહેરમાં ડિલિવરી', 'Delivery in Surat city', 'सूरत शहर में डिलिवरी'],
    'ben.1d': ['સુરતના સેવાયોગ્ય વિસ્તારોમાં.', 'In serviceable areas of Surat.', 'सूरत के सेवा क्षेत्रों में।'],
    'ben.2': ['₹{min} ન્યૂનતમ ઓર્ડર', '₹{min} minimum order', '₹{min} न्यूनतम ऑर्डर'],
    'ben.2d': ['પ્રોડક્ટ્સનો ન્યૂનતમ સબટોટલ.', 'Minimum product subtotal.', 'प्रोडक्ट्स का न्यूनतम सबटोटल।'],
    'ben.3': ['તાજું અને સ્વાદિષ્ટ', 'Fresh & tasty', 'ताज़ा और स्वादिष्ट'],
    'ben.3d': ['સ્વાદ અને તાજગી પર ધ્યાન.', 'Focus on taste and freshness.', 'स्वाद और ताज़गी पर ध्यान।'],
    'ben.4': ['સુરક્ષિત પેમેન્ટ', 'Secure payment', 'सुरक्षित पेमेंट'],
    'ben.4d': ['કેશ ઓન ડિલિવરી ઉપલબ્ધ.', 'Cash on delivery available.', 'कैश ऑन डिलिवरी उपलब्ध।'],
    'ben.5': ['ગુણવત્તાયુક્ત પ્રોડક્ટ્સ', 'Quality products', 'गुणवत्तायुक्त प्रोडक्ट्स'],
    'ben.5d': ['દરેક પેકમાં ગુણવત્તાનું ધ્યાન.', 'Quality care in every pack.', 'हर पैक में गुणवत्ता का ध्यान।'],

    /* ---- footer ---- */
    'ft.about': ['દ્વારકેશ નમકીન વિશે', 'About Dwarkesh Namkeen', 'द्वारकेश नमकीन के बारे में'],
    'ft.aboutText': ['પરંપરાગત ગુજરાતી સ્વાદ, શુદ્ધતા અને ઉત્તમ ગુણવત્તા સાથેના નમકીન અને ફરસાણનું વિશ્વસનીય નામ.', 'A trusted name for namkeen and farsan with traditional Gujarati taste, purity and top quality.', 'पारंपरिक गुजराती स्वाद, शुद्धता और उत्तम गुणवत्ता वाले नमकीन और फरसाण का भरोसेमंद नाम।'],
    'ft.quick': ['ઝડપી લિંક્સ', 'Quick Links', 'क्विक लिंक्स'],
    'ft.cats': ['નમકીન શ્રેણીઓ', 'Namkeen Categories', 'नमकीन श्रेणियाँ'],
    'ft.support': ['ગ્રાહક સહાય', 'Customer Support', 'ग्राहक सहायता'],
    'ft.contact': ['સંપર્ક માહિતી', 'Contact Information', 'संपर्क जानकारी'],
    'ft.policies': ['નીતિઓ', 'Policies', 'नीतियाँ'],
    'ft.follow': ['અમને ફોલો કરો', 'Follow us', 'हमें फ़ॉलो करें'],
    'ft.copy': ['© 2026 Dwarkesh Namkeen. તમામ અધિકાર સુરક્ષિત છે.', '© 2026 Dwarkesh Namkeen. All rights reserved.', '© 2026 Dwarkesh Namkeen. सर्वाधिकार सुरक्षित।'],
    'ft.contactUs': ['સંપર્ક કરો', 'Contact Us', 'संपर्क करें'],
    'ft.help': ['મદદ કેન્દ્ર', 'Help Center', 'सहायता केंद्र'],
    'ft.delivery': ['ડિલિવરી માહિતી', 'Delivery Info', 'डिलिवरी जानकारी'],
    'ft.refund': ['રિટર્ન અને રિફંડ', 'Returns & Refunds', 'रिटर्न और रिफंड'],
    'ft.privacy': ['ગોપનીયતા નીતિ', 'Privacy Policy', 'गोपनीयता नीति'],
    'ft.faq': ['FAQ (વારંવાર પૂછાતા પ્રશ્નો)', 'FAQ', 'FAQ (अक्सर पूछे जाने वाले प्रश्न)'],
    'ft.nlTitle': ['તાજી ઓફર અને અપડેટ્સ મેળવો', 'Get fresh offers & updates', 'ताज़ा ऑफ़र और अपडेट्स पाएँ'],
    'ft.nlSub': ['નવા પ્રોડક્ટ્સ, ખાસ ઓફર્સ અને ફેસ્ટિવલ ડીલ્સ વિશે સૌપ્રથમ જાણો.', 'Be the first to know about new products, special offers and festival deals.', 'नए प्रोडक्ट्स, ख़ास ऑफ़र्स और फेस्टिवल डील्स के बारे में सबसे पहले जानें।'],
    'ft.nlPh': ['તમારો ઈમેઈલ દાખલ કરો…', 'Enter your email…', 'अपना ईमेल दर्ज करें…'],
    'ft.f3': ['તાજું અને સ્વાદિષ્ટ નમકીન', 'Fresh & tasty namkeen', 'ताज़ा और स्वादिष्ट नमकीन'],
    'ft.pay': ['સુરક્ષિત ચુકવણી :', 'Secure payments :', 'सुरक्षित भुगतान :'],
    'ft.phone': ['ફોન', 'Phone', 'फ़ोन'],
    'ft.email': ['ઈમેઈલ', 'Email', 'ईमेल'],
    'ft.address': ['સરનામું', 'Address', 'पता'],
    'ft.city': ['ડિલિવરી વિસ્તાર: સુરત શહેર', 'Delivery area: Surat city', 'डिलिवरी क्षेत्र: सूरत शहर'],
    'pol.privacy': ['પ્રાઇવસી પોલિસી', 'Privacy Policy', 'प्राइवेसी पॉलिसी'],
    'pol.terms': ['નિયમો અને શરતો', 'Terms & Conditions', 'नियम और शर्तें'],
    'pol.shipping': ['શિપિંગ પોલિસી', 'Shipping Policy', 'शिपिंग पॉलिसी'],
    'pol.refund': ['રિટર્ન અને રિફંડ પોલિસી', 'Return & Refund Policy', 'रिटर्न और रिफंड पॉलिसी'],
    'faq': ['સામાન્ય પ્રશ્નો', 'FAQ', 'सामान्य प्रश्न'],

    /* ---- product card & page ---- */
    'card.add': ['કાર્ટમાં ઉમેરો', 'Add to Cart', 'कार्ट में जोड़ें'],
    'card.out': ['સ્ટોક ખતમ', 'Out of stock', 'स्टॉक ख़त्म'],
    'card.low': ['માત્ર {n} બાકી', 'Only {n} left', 'केवल {n} बचे'],
    'card.off': ['{n}% છૂટ', '{n}% OFF', '{n}% छूट'],
    'card.wish': ['વિશલિસ્ટમાં ઉમેરો', 'Add to wishlist', 'विशलिस्ट में जोड़ें'],
    'card.qty': ['જથ્થો', 'Quantity', 'मात्रा'],
    'card.weight': ['વજન', 'Weight', 'वज़न'],
    'w.250': ['250 ગ્રામ', '250 Gram', '250 ग्राम'],
    'w.500': ['500 ગ્રામ', '500 Gram', '500 ग्राम'],
    'w.1000': ['1 કિગ્રા', '1 KG', '1 किलो'],
    'toast.added': ['કાર્ટમાં ઉમેર્યું', 'Added to cart', 'कार्ट में जोड़ा गया'],
    'toast.stock': ['આટલો સ્ટોક ઉપલબ્ધ નથી (મહત્તમ {n})', 'Not enough stock (max {n})', 'इतना स्टॉक उपलब्ध नहीं (अधिकतम {n})'],
    'toast.wish': ['વિશલિસ્ટમાં ઉમેર્યું', 'Added to wishlist', 'विशलिस्ट में जोड़ा गया'],
    'toast.unwish': ['વિશલિસ્ટમાંથી કાઢ્યું', 'Removed from wishlist', 'विशलिस्ट से हटाया'],
    'pd.desc': ['વર્ણન', 'Description', 'विवरण'],
    'pd.ing': ['સામગ્રી', 'Ingredients', 'सामग्री'],
    'pd.reviews': ['રિવ્યુ', 'Reviews', 'रिव्यू'],
    'pd.noreviews': ['હજી સુધી કોઈ રિવ્યુ નથી. ગ્રાહકોના વાસ્તવિક રિવ્યુ ઉમેરાશે ત્યારે અહીં દેખાશે.', 'No reviews yet. Real customer reviews will appear here once they are added.', 'अभी कोई रिव्यू नहीं। असली ग्राहक रिव्यू जुड़ने पर यहाँ दिखेंगे।'],
    'pd.demo': ['નોંધ: કિંમતો અને સામગ્રી ડેમો છે – વાસ્તવિક માહિતી મળ્યા પછી બદલાશે.', 'Note: prices and ingredients are demo values – to be replaced with real data.', 'नोट: कीमतें और सामग्री डेमो हैं – असली जानकारी मिलने पर बदलेंगी।'],
    'pd.cat': ['કેટેગરી', 'Category', 'श्रेणी'],
    'pd.instock': ['સ્ટોકમાં ઉપલબ્ધ', 'In stock', 'स्टॉक में उपलब्ध'],
    'pd.notfound': ['આ પ્રોડક્ટ મળ્યું નથી.', 'Product not found.', 'यह प्रोडक्ट नहीं मिला।'],
    'pd.buy': ['હમણાં ખરીદો', 'Buy now', 'अभी खरीदें'],
    'pd.per': ['{w} ની કિંમત', 'Price for {w}', '{w} की कीमत'],

    /* ---- shop ---- */
    'shop.title': ['બધા નમકીન પ્રોડક્ટ્સ', 'All namkeen products', 'सभी नमकीन प्रोडक्ट्स'],
    'shop.offers': ['ઓફર્સ અને કોમ્બો', 'Offers & combos', 'ऑफ़र्स और कॉम्बो'],
    'shop.results': ['{n} પ્રોડક્ટ્સ', '{n} products', '{n} प्रोडक्ट्स'],
    'shop.search': ['"{q}" માટે પરિણામો', 'Results for "{q}"', '"{q}" के परिणाम'],
    'shop.none': ['કોઈ પ્રોડક્ટ મળ્યું નથી. બીજું શોધી જુઓ.', 'No products found. Try another search.', 'कोई प्रोडक्ट नहीं मिला। कुछ और खोजें।'],
    'shop.sort': ['ક્રમ', 'Sort', 'क्रम'],
    'sort.def': ['ડિફોલ્ટ', 'Default', 'डिफ़ॉल्ट'],
    'sort.lo': ['કિંમત: ઓછી થી વધુ', 'Price: low to high', 'कीमत: कम से ज़्यादा'],
    'sort.hi': ['કિંમત: વધુ થી ઓછી', 'Price: high to low', 'कीमत: ज़्यादा से कम'],
    'sort.az': ['નામ A–Z', 'Name A–Z', 'नाम A–Z'],

    /* ---- cart ---- */
    'cart.title': ['તમારી કાર્ટ', 'Your cart', 'आपकी कार्ट'],
    'cart.empty': ['તમારી કાર્ટ ખાલી છે.', 'Your cart is empty.', 'आपकी कार्ट ख़ाली है।'],
    'cart.shopmore': ['ખરીદી ચાલુ રાખો', 'Continue shopping', 'खरीदारी जारी रखें'],
    'cart.sub': ['સબટોટલ', 'Subtotal', 'सबटोटल'],
    'cart.delivery': ['ડિલિવરી ચાર્જ', 'Delivery charge', 'डिलिवरी चार्ज'],
    'cart.total': ['કુલ રકમ', 'Grand total', 'कुल राशि'],
    'cart.checkout': ['ચેકઆઉટ કરો', 'Checkout', 'चेकआउट करें'],
    'cart.view': ['કાર્ટ જુઓ', 'View cart', 'कार्ट देखें'],
    'cart.remove': ['કાઢી નાખો', 'Remove', 'हटाएँ'],
    'cart.minmsg': ['ન્યૂનતમ ઓર્ડર ₹{min} છે. ચેકઆઉટ માટે વધુ ₹{rem} ના પ્રોડક્ટ્સ ઉમેરો.', 'Minimum order is ₹{min}. Add products worth ₹{rem} more to checkout.', 'न्यूनतम ऑर्डर ₹{min} है। चेकआउट के लिए ₹{rem} के और प्रोडक्ट्स जोड़ें।'],
    'cart.minok': ['ન્યૂનતમ ઓર્ડર ₹{min} પૂર્ણ થયો.', 'Minimum order of ₹{min} reached.', 'न्यूनतम ऑर्डर ₹{min} पूरा हुआ।'],
    'cart.item': ['પ્રોડક્ટ', 'Product', 'प्रोडक्ट'],
    'cart.price': ['કિંમત', 'Price', 'कीमत'],
    'cart.qty': ['જથ્થો', 'Qty', 'मात्रा'],
    'cart.line': ['કુલ', 'Total', 'कुल'],
    'cart.pinnote': ['ડિલિવરી ચાર્જ પિનકોડ મુજબ ચેકઆઉટમાં નક્કી થશે.', 'Delivery charge is finalised by pincode.', 'डिलिवरी चार्ज पिनकोड के अनुसार तय होगा।'],
    'cart.clear': ['કાર્ટ ખાલી કરો', 'Clear cart', 'कार्ट ख़ाली करें'],
    'pin.ph': ['સુરતનો પિનકોડ લખો', 'Enter Surat pincode', 'सूरत का पिनकोड लिखें'],
    'pin.check': ['ચેક કરો', 'Check', 'जाँचें'],
    'pin.ok': ['સુરતમાં ડિલિવરી ઉપલબ્ધ છે. ડિલિવરી ચાર્જ ₹{c}.', 'Delivery available in Surat. Delivery charge ₹{c}.', 'सूरत में डिलिवरी उपलब्ध है। डिलिवरी चार्ज ₹{c}।'],
    'pin.bad': ['માફ કરશો, હાલમાં અમે ફક્ત સુરત શહેરમાં જ ડિલિવરી આપીએ છીએ.', 'Sorry, we currently deliver only within Surat city.', 'क्षमा करें, फ़िलहाल हम केवल सूरत शहर में ही डिलिवरी देते हैं।'],
    'pin.invalid': ['6 અંકનો સાચો પિનકોડ લખો.', 'Enter a valid 6-digit pincode.', '6 अंकों का सही पिनकोड लिखें।'],

    /* ---- checkout ---- */
    'co.title': ['ચેકઆઉટ', 'Checkout', 'चेकआउट'],
    'co.details': ['ડિલિવરી વિગતો', 'Delivery details', 'डिलिवरी विवरण'],
    'co.name': ['પૂરું નામ', 'Full name', 'पूरा नाम'],
    'co.phone': ['મોબાઇલ નંબર', 'Mobile number', 'मोबाइल नंबर'],
    'co.email': ['ઈમેઈલ (વૈકલ્પિક)', 'Email (optional)', 'ईमेल (वैकल्पिक)'],
    'co.address': ['સંપૂર્ણ સરનામું', 'Full address', 'पूरा पता'],
    'co.pin': ['પિનકોડ', 'Pincode', 'पिनकोड'],
    'co.city': ['શહેર', 'City', 'शहर'],
    'co.note': ['ઓર્ડર નોંધ (વૈકલ્પિક)', 'Order note (optional)', 'ऑर्डर नोट (वैकल्पिक)'],
    'co.payment': ['પેમેન્ટ પદ્ધતિ', 'Payment method', 'पेमेंट विधि'],
    'pay.cod': ['કેશ ઓન ડિલિવરી', 'Cash on Delivery', 'कैश ऑन डिलिवरी'],
    'pay.upi': ['UPI', 'UPI', 'UPI'],
    'pay.card': ['ક્રેડિટ / ડેબિટ કાર્ડ', 'Credit / Debit Card', 'क्रेडिट / डेबिट कार्ड'],
    'pay.soon': ['પેમેન્ટ ગેટવે જોડાયા પછી ચાલુ થશે', 'Enabled after a payment gateway is connected', 'पेमेंट गेटवे जुड़ने के बाद चालू होगा'],
    'co.place': ['ઓર્ડર આપો', 'Place order', 'ऑर्डर दें'],
    'co.summary': ['ઓર્ડર સારાંશ', 'Order summary', 'ऑर्डर सारांश'],
    'co.demo': ['આ ડેમો વેબસાઇટ છે – ઓર્ડર સર્વર પર સેવ થતો નથી. સાચા ઓર્ડર માટે બેકએન્ડ (Laravel) જોડવું જરૂરી છે.', 'This is a demo – the order is not stored on a server. A backend (Laravel) is required for real orders.', 'यह डेमो है – ऑर्डर सर्वर पर सेव नहीं होता। असली ऑर्डर के लिए बैकएंड (Laravel) जोड़ना ज़रूरी है।'],
    'co.err.name': ['નામ લખો.', 'Enter your name.', 'नाम लिखें।'],
    'co.err.phone': ['10 અંકનો સાચો મોબાઇલ નંબર લખો.', 'Enter a valid 10-digit mobile number.', '10 अंकों का सही मोबाइल नंबर लिखें।'],
    'co.err.addr': ['સરનામું લખો.', 'Enter your address.', 'पता लिखें।'],
    'co.err.email': ['સાચું ઈમેઈલ લખો.', 'Enter a valid email.', 'सही ईमेल लिखें।'],
    'co.empty': ['ચેકઆઉટ માટે કાર્ટમાં પ્રોડક્ટ ઉમેરો.', 'Add products to your cart to checkout.', 'चेकआउट के लिए कार्ट में प्रोडक्ट जोड़ें।'],
    'ty.title': ['આભાર! તમારો ઓર્ડર મળ્યો.', 'Thank you! Your order is received.', 'धन्यवाद! आपका ऑर्डर मिल गया।'],
    'ty.id': ['ઓર્ડર નંબર', 'Order number', 'ऑर्डर नंबर'],
    'ty.demo': ['(ડેમો ઓર્ડર – સર્વર પર સેવ થયો નથી)', '(Demo order – not stored on a server)', '(डेमो ऑर्डर – सर्वर पर सेव नहीं हुआ)'],
    'ty.none': ['કોઈ તાજેતરનો ઓર્ડર મળ્યો નથી.', 'No recent order found.', 'कोई हालिया ऑर्डर नहीं मिला।'],
    'ty.to': ['ડિલિવરી સરનામું', 'Delivery address', 'डिलिवरी पता'],

    /* ---- account ---- */
    'acc.title': ['મારું ખાતું', 'My Account', 'मेरा खाता'],
    'acc.login': ['લૉગિન', 'Login', 'लॉगिन'],
    'acc.register': ['નવું ખાતું', 'Register', 'रजिस्टर'],
    'acc.password': ['પાસવર્ડ', 'Password', 'पासवर्ड'],
    'acc.orders': ['મારા ઓર્ડર', 'My orders', 'मेरे ऑर्डर'],
    'acc.noorders': ['હજી કોઈ ઓર્ડર નથી.', 'No orders yet.', 'अभी कोई ऑर्डर नहीं।'],
    'acc.wishlist': ['મારી વિશલિસ્ટ', 'My wishlist', 'मेरी विशलिस्ट'],
    'acc.nowish': ['વિશલિસ્ટ ખાલી છે.', 'Your wishlist is empty.', 'विशलिस्ट ख़ाली है।'],
    'acc.hello': ['નમસ્તે, {n}', 'Hello, {n}', 'नमस्ते, {n}'],
    'acc.logout': ['લૉગ આઉટ', 'Log out', 'लॉग आउट'],
    'acc.demo': ['ડેમો લૉગિન – પાસવર્ડ સેવ થતો નથી, માહિતી ફક્ત આ બ્રાઉઝરમાં રહે છે. સાચા ખાતા માટે બેકએન્ડ જરૂરી છે.', 'Demo login – passwords are not stored; data stays in this browser only. Real accounts need a backend.', 'डेमो लॉगिन – पासवर्ड सेव नहीं होता; जानकारी केवल इस ब्राउज़र में रहती है। असली खाते के लिए बैकएंड चाहिए।'],
    'acc.fill': ['બધી વિગતો ભરો.', 'Please fill all fields.', 'सभी जानकारी भरें।'],

    /* ---- contact ---- */
    'ct.title': ['અમારો સંપર્ક કરો', 'Contact Us', 'हमसे संपर्क करें'],
    'ct.sub': ['ઓર્ડર, બલ્ક / ફેસ્ટિવલ ઓર્ડર અથવા કોઈ પ્રશ્ન માટે સંદેશ મોકલો.', 'Send a message for orders, bulk / festival orders or any question.', 'ऑर्डर, बल्क / फेस्टिवल ऑर्डर या किसी भी प्रश्न के लिए संदेश भेजें।'],
    'ct.msg': ['તમારો સંદેશ', 'Your message', 'आपका संदेश'],
    'ct.send': ['સંદેશ મોકલો', 'Send message', 'संदेश भेजें'],
    'ct.sent': ['આભાર! (ડેમો: સંદેશ સર્વર પર મોકલાયો નથી. સંપર્ક વિગતો ઉમેર્યા પછી અથવા બેકએન્ડ જોડ્યા પછી ફોર્મ કામ કરશે.)', 'Thank you! (Demo: message was not sent to a server. The form will work once contact details/backend are connected.)', 'धन्यवाद! (डेमो: संदेश सर्वर पर नहीं भेजा गया। संपर्क जानकारी/बैकएंड जुड़ने के बाद फ़ॉर्म काम करेगा।)'],
    'ct.hours': ['સમય', 'Hours', 'समय'],
    'ct.area': ['ડિલિવરી વિસ્તાર', 'Delivery area', 'डिलिवरी क्षेत्र'],

    /* ---- generic ---- */
    'home': ['હોમ', 'Home', 'होम'],
    'subtotal': ['સબટોટલ', 'Subtotal', 'सबटोटल'],
    'back.home': ['હોમ પેજ પર જાઓ', 'Back to home', 'होम पेज पर जाएँ'],
    'err404': ['પેજ મળ્યું નથી', 'Page not found', 'पेज नहीं मिला'],
    'err404d': ['તમે શોધો છો તે પેજ અસ્તિત્વમાં નથી.', 'The page you are looking for does not exist.', 'आप जो पेज खोज रहे हैं वह मौजूद नहीं है।'],
    'blog.title': ['નમકીન બ્લોગ', 'Namkeen Blog', 'नमकीन ब्लॉग'],
    'blog.tag1': ['માહિતી', 'knowledge', 'जानकारी'],
    'blog.tag2': ['સ્વાદ', 'taste', 'स्वाद'],
    'blog.tag3': ['તહેવાર', 'festival', 'त्योहार'],
    'blog.tag4': ['ટિપ્સ', 'tips', 'टिप्स'],
    'blog.notfound': ['લેખ મળ્યો નથી.', 'Article not found.', 'लेख नहीं मिला।'],
    'about.title': ['અમારા વિશે', 'About Us', 'हमारे बारे में']
  };

  var lang = 'gu';
  try { var s = localStorage.getItem('dn_lang'); if (LANGS.indexOf(s) !== -1) lang = s; } catch (e) {}
  var I18N = window.I18N = {
    langs: LANGS, lang: lang, i: LANGS.indexOf(lang), dict: D,
    extend: function (obj) { for (var k in obj) D[k] = obj[k]; },
    t: function (key, params) {
      var e = D[key];
      var s = e ? (e[I18N.i] || e[1] || e[0]) : key;
      if (params) for (var p in params) s = s.split('{' + p + '}').join(params[p]);
      return s;
    },
    pick: function (arr) { return arr[I18N.i] || arr[1] || arr[0]; },
    setLang: function (l) {
      try { localStorage.setItem('dn_lang', l); } catch (e) {}
      location.reload();
    },
    apply: function (root) {
      root = root || document;
      var q = function (sel, fn) { Array.prototype.forEach.call(root.querySelectorAll(sel), fn); };
      var min = (window.DN && DN.config.minOrder) || 500;
      q('[data-i18n]', function (el) { el.textContent = I18N.t(el.getAttribute('data-i18n'), { min: min }); });
      q('[data-i18n-html]', function (el) { el.innerHTML = I18N.t(el.getAttribute('data-i18n-html'), { min: min }); });
      q('[data-i18n-ph]', function (el) { el.setAttribute('placeholder', I18N.t(el.getAttribute('data-i18n-ph'))); });
      q('[data-i18n-aria]', function (el) { var v = I18N.t(el.getAttribute('data-i18n-aria')); el.setAttribute('aria-label', v); el.setAttribute('title', v); });
      document.documentElement.setAttribute('lang', lang);
    }
  };
})();
