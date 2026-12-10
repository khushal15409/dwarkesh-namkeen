{{-- Hidden form the line's −, + and remove buttons submit (each sends its own q; 0 removes). --}}
<form id="{{ $formId }}" method="POST" action="{{ route('cart.update') }}" data-dn-ajax hidden>
  @csrf
  @method('PATCH')
  <input type="hidden" name="id" value="{{ $line['product']->slug }}">
  <input type="hidden" name="w" value="{{ $line['weight'] }}">
</form>
