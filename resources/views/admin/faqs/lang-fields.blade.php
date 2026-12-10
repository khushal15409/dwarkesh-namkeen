{{-- One language of the FAQ form ($code, $language, $optional, $faq). --}}
<x-admin.input :name="'question_'.$code" label="Question" :value="$faq->{'question_'.$code}" maxlength="200" :required="! $optional" class="sm:col-span-2"
    :hint="$optional ? 'Optional. English is shown if empty.' : null" />
<x-admin.textarea :name="'answer_'.$code" label="Answer" :value="$faq->{'answer_'.$code}" rows="4" maxlength="2000" :required="! $optional" class="sm:col-span-2"
    hint="Write :min where the minimum order amount should appear." />
