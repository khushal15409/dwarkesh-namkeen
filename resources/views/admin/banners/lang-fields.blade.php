{{-- One language of the banner form ($code, $language, $optional, $banner). Promo-only fields hide for hero slides. --}}
<x-admin.input :name="'title_'.$code" label="Title" :value="$banner->{'title_'.$code}" maxlength="160" :required="! $optional" class="sm:col-span-2"
    :hint="$optional ? 'Optional. English is shown if empty.' : null" />
<x-admin.input :name="'eyebrow_'.$code" label="Small heading" :value="$banner->{'eyebrow_'.$code}" maxlength="60" placeholder="Best Seller" data-for-placement="promo" />
<x-admin.input :name="'cta_'.$code" label="Button text" :value="$banner->{'cta_'.$code}" maxlength="40" hint="Empty uses “Shop now”." />
<x-admin.textarea :name="'text_'.$code" label="Text" :value="$banner->{'text_'.$code}" rows="2" maxlength="400" class="sm:col-span-2"
    hint="Write :min where the minimum order amount should appear." />
<x-admin.textarea :name="'points_'.$code" label="Points" :value="$banner->{'points_'.$code}" rows="3" maxlength="400" class="sm:col-span-2"
    hint="One per line. Shown as ticks on the large promo card." data-for-placement="promo" />
