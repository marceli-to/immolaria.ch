{{--
	One field of the enquiry form, as in the design: the label at the top of a 48px field, the entry
	below it on a Midnight line (60 %), the arrow on selects. An error takes the label's place, in red,
	and turns the line red; it goes once the field is edited. Errors come from Blade after a reload and
	from Alpine (contact-form.js) after a background post.

	empty: whether a select starts with an empty option (false: the first option is preselected).
--}}
@props([
	'name',
	'label',
	'type' => 'text',
	'autocomplete' => null,
	'inputmode' => null,
	'required' => false,
	'options' => [],
	'empty' => true,
])

@php
	$id = "kontakt-{$name}";
	// The arrow's url is relative to resources/css/app.css, where Tailwind writes the class, so Vite bundles it.
	$control = 'w-full appearance-none rounded-none border-0 border-b border-midnight/60 bg-transparent px-0 pt-0 pb-4 text-midnight transition-colors focus:border-midnight focus:outline-none aria-invalid:border-error aria-invalid:focus:border-error';
@endphp

<div {{ $attributes->class('group flex flex-col lg:gap-8') }}>
	<label
		for="{{ $id }}"
		class="opacity-80 group-has-[[aria-invalid=true]]:text-error group-has-[[aria-invalid=true]]:opacity-100"
		x-text="error('{{ $name }}') || @js($label)"
	>{{ $errors->first($name) ?: $label }}</label>

	@if ($type === 'select')
		<select
			id="{{ $id }}"
			name="{{ $name }}"
			class="{{ $control }} h-26 cursor-pointer bg-[url(../images/pfeil-unten.svg)] bg-position-[right_2px_top_8px] bg-no-repeat pr-24"
			@error($name) aria-invalid="true" @enderror
			:aria-invalid="errors.{{ $name }} ? 'true' : null"
			@input="clear('{{ $name }}')"
		>
			@if ($empty)
				<option value=""></option>
			@endif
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
			@input="clear('{{ $name }}')"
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
			@input="clear('{{ $name }}')"
		>
	@endif

	</div>
