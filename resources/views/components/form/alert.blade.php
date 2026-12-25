{{-- Message about the whole form, such as "couldn't save". --}}
<p data-form-error role="alert" {{ $attributes->class('rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700 empty:hidden') }}>{{ session('form_error') }}</p>
