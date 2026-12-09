<section class="dn-hero-slider position-relative">
  <div class="swiper dn-hero-swiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide dn-slide dn-slide--cream">
        <div class="dn-slide-bg" style="background-image: url('{{ asset('images/banners/01.jpg') }}');"></div>
        <div class="container-lg h-100">
          <div class="dn-slide-text">
            <h1 class="dn-anim dn-anim-1">અસલ સુરતી સ્વાદ, હવે તમારા દરવાજે!</h1>
            <p class="dn-anim dn-anim-2">તાજા સેવ, ગાંઠિયા, ચેવડો અને ફરસાણ – દરેક કોળિયે અસલ ગુજરાતી મજા</p>
            <a href="{{ url('shop.html') }}" class="btn dn-slide-btn dn-anim dn-anim-3">હમણાં ઓર્ડર કરો <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
      <div class="swiper-slide dn-slide dn-slide--red">
        <div class="dn-slide-bg" style="background-image: url('{{ asset('images/banners/03.jpg') }}');"></div>
        <div class="container-lg h-100">
          <div class="dn-slide-text">
            <h1 class="dn-anim dn-anim-1">તહેવાર હોય કે મહેમાન – સ્વાદ તો દ્વારકેશનો!</h1>
            <p class="dn-anim dn-anim-2">ફેમિલી કોમ્બો અને ગિફ્ટ પેક – આખા પરિવાર માટે એક જ બોક્સમાં</p>
            <a href="{{ url('shop.html?cat=giftpack') }}" class="btn dn-slide-btn dn-anim dn-anim-3">કોમ્બો જુઓ <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
      <div class="swiper-slide dn-slide dn-slide--gold">
        <div class="dn-slide-bg" style="background-image: url('{{ asset('images/banners/02.jpg') }}');"></div>
        <div class="container-lg h-100">
          <div class="dn-slide-text">
            <h1 class="dn-anim dn-anim-1">ચા સાથે ચટાકો, હવે ઘેર બેઠા!</h1>
            <p class="dn-anim dn-anim-2">₹500 થી વધુના ઓર્ડર પર સુરત શહેરમાં ડિલિવરી</p>
            <a href="{{ url('shop.html') }}" class="btn dn-slide-btn dn-anim dn-anim-3">હમણાં ઓર્ડર કરો <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      </div>
    </div>
    <button class="dn-hero-prev" aria-label="Previous">&#10094;</button>
    <button class="dn-hero-next" aria-label="Next">&#10095;</button>
    <div class="swiper-pagination dn-hero-pagination"></div>
  </div>
</section>
