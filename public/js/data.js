/* =====================================================================
   Dwarkesh Namkeen – site settings + product catalogue (frontend demo)
   ---------------------------------------------------------------------
   EVERYTHING business-specific lives in this file so it can be replaced
   by an API (e.g. Laravel) later:
     DN.config     – contact info, minimum order, delivery area & charges
     DN.categories – category list (names are in js/i18n.js: cat.<id>)
     DN.products   – catalogue. Prices are DEMO prices (per KG) – replace.
   Prices for 250 g / 500 g / 1 KG are calculated from the per-KG price.
   ===================================================================== */
window.DN = window.DN || {};

DN.config = {
  brand: 'Dwarkesh Namkeen',
  /* ---- contact details: leave '' until the real details are known.
         Empty values are hidden / shown as "coming soon" – nothing is invented. ---- */
  phone: '',          // e.g. '+91 98XXXXXXXX'
  whatsapp: '',       // digits only with country code, e.g. '9198XXXXXXXX'
  email: '',
  address: '',
  social: { facebook: '', instagram: '', youtube: '', twitter: '' },

  /* ---- business rules ---- */
  currency: '₹',
  minOrder: 500,            // minimum PRODUCT subtotal (without delivery)
  defaultDeliveryCharge: 50, // fixed charge (DEMO value) – paid by customer
  areaCharges: {            // optional area-wise override: pincode -> charge
    // '395007': 40,
  },
  serviceCity: 'Surat',
  /* Serviceable Surat pincodes (verify / extend before launch) */
  servicePincodes: ['395001','395002','395003','395004','395005','395006','395007','395008','395009','395010'],
  usePhotos: false,         // set true once real photos exist in images/photos/** (avoids 404s until then)
  photoExt: 'jpg',          // real photos in images/photos/** use this extension
  demoPrices: true          // shows a "demo prices" note until real prices are added
};

DN.weights = [250, 500, 1000];

/* Common image used for every category / product (files in images/categories & images/products) */
var DN_CAT_IMG = 'images/categories/Vibrant%20Chivda%20Bowl%20Icon.png';
var DN_PRODUCT_IMG = 'images/products/Vibrant%20Chivda%20Bowl%20Icon.png';

DN.categories = [
  { id: 'sev',       icon: 'dn-sev' },
  { id: 'gathiya',   icon: 'dn-gathiya' },
  { id: 'chevdo',    icon: 'dn-chevdo' },
  { id: 'mix',       icon: 'dn-mix' },
  { id: 'farsan',    icon: 'dn-farsan' },
  { id: 'chakri',    icon: 'dn-chakri' },
  { id: 'khakhra',   icon: 'dn-khakhra' },
  { id: 'papad',     icon: 'dn-papad' },
  { id: 'mithai',    icon: 'dn-mithai' },
  { id: 'dryfruits', icon: 'dn-dryfruits' },
  { id: 'wafers',    icon: 'dn-wafers' },
  { id: 'giftpack',  icon: 'dn-giftpack' }
].map(function (c) { c.img = DN_CAT_IMG; return c; });

/* n = name [gu, en, hi]; kg / mrpKg = selling price & MRP per KG (DEMO);
   weights = optional list (default 250/500/1000); stock = optional per-weight stock */
DN.products = [
  { id: 'surti-sev',          cat: 'sev',       n: ['સુરતી સેવ', 'Surti Sev', 'सूरती सेव'],                         kg: 320, mrpKg: 360, offer: 1 },
  { id: 'bhavnagari-gathiya', cat: 'gathiya',   n: ['ભાવનગરી ગાંઠિયા', 'Bhavnagari Gathiya', 'भावनगरी गाठिया'],      kg: 360, mrpKg: 400 },
  { id: 'lasan-sev',          cat: 'sev',       n: ['લસણ સેવ', 'Garlic Sev', 'लहसुन सेव'],                          kg: 340, mrpKg: 380 },
  { id: 'masala-sev',         cat: 'sev',       n: ['મસાલા સેવ', 'Masala Sev', 'मसाला सेव'],                        kg: 330, mrpKg: 370 },
  { id: 'mix-chevdo',         cat: 'chevdo',    n: ['મિક્સ ચેવડો', 'Mix Chevdo', 'मिक्स चिवड़ा'],                    kg: 300, mrpKg: 340 },
  { id: 'pauva-chevdo',       cat: 'chevdo',    n: ['પૌવા ચેવડો', 'Poha Chevdo', 'पोहा चिवड़ा'],                     kg: 280, mrpKg: 320 },
  { id: 'bhakarwadi',         cat: 'farsan',    n: ['ભાખરવડી', 'Bhakarwadi', 'भाखरवड़ी'],                           kg: 420, mrpKg: 460, stock: { 1000: 0 } },
  { id: 'masala-chakri',      cat: 'chakri',    n: ['મસાલા ચકરી', 'Masala Chakri', 'मसाला चकरी'],                    kg: 380, mrpKg: 420, offer: 1 },
  { id: 'methi-khakhra',      cat: 'khakhra',   n: ['મેથી ખાખરા', 'Methi Khakhra', 'मेथी खाखरा'],                    kg: 400, mrpKg: 440, offer: 1 },
  { id: 'special-farsan',     cat: 'farsan',    n: ['સ્પેશિયલ ફરસાણ', 'Special Farsan', 'स्पेशल फरसाण'],               kg: 360, mrpKg: 400 },
  { id: 'udad-papad',         cat: 'papad',     n: ['અડદ પાપડ', 'Udad Papad', 'उड़द पापड़'],                         kg: 380, mrpKg: 430 },
  { id: 'farsi-puri',         cat: 'farsan',    n: ['ફરસી પૂરી', 'Farsi Puri', 'फरसी पूरी'],                          kg: 340, mrpKg: 380 },
  { id: 'kaju-katli',         cat: 'mithai',    n: ['કાજુ કતરી', 'Kaju Katli', 'काजू कतली'],                         kg: 900, mrpKg: 1000, offer: 1 },
  { id: 'mohanthal',          cat: 'mithai',    n: ['મોહનથાળ', 'Mohanthal', 'मोहनथाल'],                              kg: 560, mrpKg: 620, stock: { 250: 3 } },
  { id: 'mix-dryfruits',      cat: 'dryfruits', n: ['મિક્સ ડ્રાયફ્રૂટ્સ', 'Mixed Dry Fruits', 'मिक्स ड्राइफ्रूट्स'],      kg: 1100, mrpKg: 1250 },
  { id: 'roasted-almonds',    cat: 'dryfruits', n: ['શેકેલી બદામ', 'Roasted Almonds', 'भुने बादाम'],                  kg: 1000, mrpKg: 1150 },
  { id: 'banana-wafers',      cat: 'wafers',    n: ['કેળા વેફર્સ', 'Banana Wafers', 'केला वेफर्स'],                   kg: 360, mrpKg: 400 },
  { id: 'potato-wafers',      cat: 'wafers',    n: ['બટાકા વેફર્સ', 'Potato Wafers', 'आलू वेफर्स'],                   kg: 340, mrpKg: 380 },
  { id: 'mix-namkeen',        cat: 'mix',       n: ['મિક્સ નમકીન', 'Mix Namkeen', 'मिक्स नमकीन'],                     kg: 320, mrpKg: 360, offer: 1 },
  { id: 'navratna-mix',       cat: 'mix',       n: ['નવરત્ન મિક્સ', 'Navratna Mix', 'नवरत्न मिक्स'],                  kg: 350, mrpKg: 390 },
  { id: 'festival-gift-box',  cat: 'giftpack',  n: ['ફેસ્ટિવલ ગિફ્ટ બોક્સ', 'Festival Gift Box', 'फेस्टिवल गिफ्ट बॉक्स'], kg: 540, mrpKg: 600, weights: [500, 1000], offer: 1 },
  { id: 'family-combo',       cat: 'giftpack',  n: ['ફેમિલી કોમ્બો પેક', 'Family Combo Pack', 'फैमिली कॉम्बो पैक'],     kg: 480, mrpKg: 550, weights: [500, 1000], offer: 1 }
];

/* which products show in which homepage section (ids) */
DN.sections = {
  best:     ['surti-sev','bhavnagari-gathiya','lasan-sev','masala-sev','mix-chevdo','pauva-chevdo','bhakarwadi','masala-chakri','methi-khakhra','special-farsan'],
  featured: ['bhavnagari-gathiya','mix-chevdo','bhakarwadi','masala-chakri','kaju-katli','mix-dryfruits','festival-gift-box','family-combo','masala-sev'],
  popular:  ['surti-sev','masala-sev','pauva-chevdo','methi-khakhra','special-farsan','banana-wafers','mix-namkeen','mohanthal','bhavnagari-gathiya'],
  fresh:    ['navratna-mix','mix-namkeen','potato-wafers','roasted-almonds','farsi-puri','udad-papad','lasan-sev','family-combo','festival-gift-box']
};

DN.blogPosts = [
  { id: 'popular-namkeen',   img: 'images/blog-1.jpg', date: '2026-11-10', tag: 'blog.tag1' },
  { id: 'surti-sev',         img: 'images/blog-2.jpg', date: '2026-11-18', tag: 'blog.tag2' },
  { id: 'festival-namkeen',  img: 'images/blog-3.jpg', date: '2026-11-25', tag: 'blog.tag3' },
  { id: 'store-namkeen',     img: 'images/blog-1.jpg', date: '2026-12-01', tag: 'blog.tag4' }
];

/* ---------------- helpers ---------------- */
DN.byId = function (id) { return DN.products.filter(function (p) { return p.id === id; })[0]; };
DN.cat = function (id) { return DN.categories.filter(function (c) { return c.id === id; })[0]; };
DN.pWeights = function (p) { return p.weights || DN.weights; };
DN.price = function (p, w) {
  var sell = Math.round(p.kg * w / 1000), mrp = Math.round(p.mrpKg * w / 1000);
  return { sell: sell, mrp: mrp, off: mrp > sell ? Math.round((mrp - sell) * 100 / mrp) : 0 };
};
DN.stock = function (p, w) {
  var s = p.stock && p.stock[w] != null ? p.stock[w] : 40;
  return s;
};
DN.money = function (n) { return DN.config.currency + Number(n).toLocaleString('en-IN'); };
DN.img = function (p) { return DN_PRODUCT_IMG; };
DN.gallery = function (p) {
  return [DN_PRODUCT_IMG, DN_PRODUCT_IMG, DN_PRODUCT_IMG];
};
DN.isServiceable = function (pin) { return DN.config.servicePincodes.indexOf(String(pin)) !== -1; };
DN.deliveryFor = function (pin) {
  var a = DN.config.areaCharges;
  return (pin && a[pin] != null) ? a[pin] : DN.config.defaultDeliveryCharge;
};
DN.waLink = function (text) {
  var n = DN.config.whatsapp;
  return n ? 'https://wa.me/' + n + (text ? '?text=' + encodeURIComponent(text) : '') : '';
};

/* ---------------------------------------------------------------------
   Real photos drop-in: for every illustrated image  images/<path>.svg
   the site first tries the real photo  images/photos/<path>.<photoExt>
   and silently falls back to the illustration if the photo is missing.
   e.g. images/products/surti-sev.svg  ->  images/photos/products/surti-sev.jpg
   --------------------------------------------------------------------- */
DN.photoPath = function (svg) { return svg.replace(/^images\//, 'images/photos/').replace(/\.svg$/, '.' + DN.config.photoExt); };
DN.pic = function (svg) {
  if (!DN.config.usePhotos) return 'src="' + svg + '"';
  return 'src="' + DN.photoPath(svg) + '" onerror="this.onerror=null;this.src=\'' + svg + '\'"';
};
