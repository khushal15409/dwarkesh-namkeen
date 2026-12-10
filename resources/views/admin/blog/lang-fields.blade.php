{{-- One language of the blog post form ($code, $language, $optional, $post, $examples). --}}
<x-admin.input :name="'title_'.$code" label="Title" :value="$post->{'title_'.$code}" maxlength="160" :required="! $optional"
    :placeholder="$examples[$code]['title']" class="sm:col-span-2" :data-slug-source="$code === 'en' ? true : null" />
<x-admin.input :name="'tag_'.$code" label="Tag" :value="$post->{'tag_'.$code}" maxlength="40" :required="! $optional"
    :placeholder="$examples[$code]['tag']" hint="One word shown on the cover, e.g. tips." />
<div class="hidden sm:block" aria-hidden="true"></div>
<x-admin.textarea :name="'excerpt_'.$code" label="Summary" :value="$post->{'excerpt_'.$code}" rows="2" maxlength="400" :required="! $optional"
    hint="Shown on blog cards and as the post’s opening line." class="sm:col-span-2" />
<x-admin.textarea :name="'body_'.$code" label="Article" :value="$post->{'body_'.$code}" rows="10" maxlength="20000" :required="! $optional"
    hint="Each new line starts a new paragraph." class="sm:col-span-2" />
