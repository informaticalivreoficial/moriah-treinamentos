@component('mail::layout')

{{-- Header --}}
@slot('header')
    @component('mail::header', ['url' => config('app.url')])
        <!-- header here -->
    @endcomponent
@endslot
{{-- Body --}}
    <div style="width:100%; padding:10px;"> 
        <div style="background:#FFF;">       
            @php echo nl2br($mensagem); @endphp            
        </div> 
    </div>
{{-- Footer --}}
@slot('footer')
    @component('mail::footer')
        <div style="width:100%; margin:20px 0; text-align:center; font-size:10px;"><pre>Sistema de consultas desenvolvido por {{ config('app.desenvolvedor_nome') }} <br> <a href="mailto:{{ config('app.desenvolvedor_email') }}">{{ config('app.desenvolvedor_email') }}</a></pre></div>
    @endcomponent
@endslot

@endcomponent