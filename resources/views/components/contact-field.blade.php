{{--
	One field of the enquiry form, as in the design: the label at the top of a 48px field, the entry
	below it on a Midnight line (60 %), the arrow on selects. Errors come from Blade after a reload
	and from Alpine (contact-form.js) after a background post.
--}}
@props([
	'name',
	'label',
	'type' => 'text',
	'autocomplete' => null,
	'inputmode' => null,
	'required' => false,
	'options' => [],
])

@php
	$id = "kontakt-{$name}";
	// The arrow's url is relative to resources/css/app.css, where Tailwind writes the class, so Vite bundles it.
	$control = 'w-full appearance-none rounded-none border-0 border-b border-midnight/60 bg-transparent px-0 pt-0 pb-4 text-midnight transition-colors focus:border-midnight focus:outline-none aria-invalid:border-error';
@endphp

<div {{ $attributes->class('flex flex-col') }}>
	<label for="{{ $id }}" class="opacity-80">{{ $label }}</label>

	@if ($type === 'select')
		<select
			id="{{ $id }}"
			name="{{ $name }}"
			class="{{ $control }} h-26 cursor-pointer bg-[url(../images/pfeil-unten.svg)] bg-position-[right_2px_top_8px] bg-no-repeat pr-24"
			@error($name) aria-invalid="true" @enderror
			:aria-invalid="errors.{{ $name }} ? 'true' : null"
			aria-describedby="{{ $id }}-error"
		>
			<option value=""></option>
			@foreach ($options as $option)
				<option value="{{ $option }}" @selected(old($name) === $option)>{{ $option }}</option>
			@endforeach
		</select>
	@elseif ($type === 'textarea')
		<textarea
			id="{{ $id }}"
			name="{{ $name }}"
			rows="3"
			maxlength="5000"
			class="{{ $control }} h-66 resize-none"
			@error($name) aria-invalid="true" @enderror
			:aria-invalid="errors.{{ $name }} ? 'true' : null"
			aria-describedby="{{ $id }}-error"
		>{{ old($name) }}</textarea>
	@else
		<input
			id="{{ $id }}"
			name="{{ $name }}"
			type="{{ $type }}"
			value="{{ old($name) }}"
			@if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
			@if ($inputmode) inputmode="{{ $inputmode }}" @endif
			@if ($required) required aria-required="true" @endif
			class="{{ $control }} h-26"
			@error($name) aria-invalid="true" @enderror
			:aria-invalid="errors.{{ $name }} ? 'true' : null"
			aria-describedby="{{ $id }}-error"
		>
	@endif

	<p id="{{ $id }}-error" class="mt-4 text-xs text-error empty:hidden" x-text="error('{{ $name }}')">@error($name){{ $message }}@enderror</p>
</div>
