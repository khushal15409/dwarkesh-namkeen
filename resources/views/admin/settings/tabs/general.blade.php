<x-admin.card title="Store & contact" icon="phone" description="Shown in the header, footer and contact page. Empty fields stay hidden on the website.">
    <x-admin.input name="brand" label="Store name" :value="$s['brand']" required maxlength="80" class="sm:col-span-2" />
    <x-admin.input name="phone" label="Phone" type="tel" :value="$s['phone']" placeholder="+91 98765 43210" autocomplete="off" />
    <x-admin.input name="whatsapp" label="WhatsApp number" type="tel" inputmode="numeric" prefix="wa.me/" :value="$s['whatsapp']"
        placeholder="919876543210" hint="Country code + number. Order and chat buttons open this." />
    <x-admin.input name="email" label="Email" type="email" :value="$s['email']" placeholder="hello@example.com" class="sm:col-span-2" />
</x-admin.card>

<x-admin.card title="Shop address" icon="pin" description="Printed on the contact page and in the footer.">
    <div class="sm:col-span-2">
        <label for="f-address" class="field-label">Full address</label>
        <textarea id="f-address" name="address" class="control" rows="3" maxlength="300" placeholder="Shop no., street, area, Surat – 3950XX"
            @error('address') aria-invalid="true" @enderror>{{ old('address', $s['address']) }}</textarea>
        <x-admin.error :message="$errors->first('address')" />
    </div>
</x-admin.card>
