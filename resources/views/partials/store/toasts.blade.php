@php($message = session('toast') ?: $errors->first('id') ?: $errors->first('w') ?: $errors->first('q'))
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="dnToasts" style="z-index:2000">
  @if ($message)
    <div class="toast show align-items-center text-bg-dark border-0" role="status" data-dn-flash>
      <div class="d-flex"><div class="toast-body">{{ $message }}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="{{ __('dn.aria.close') }}"></button></div>
    </div>
  @endif
</div>
