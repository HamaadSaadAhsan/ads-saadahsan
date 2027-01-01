@props(['programme'])

@php
    $notices = [
        'st-kitts' => 'The St Kitts and Nevis citizenship by investment program is scheduled to close on 1 January 2030. New applications will be accepted until 31 January 2029, while applications submitted before the deadline may continue to be processed until 31 December 2029.',
        'antigua' => 'The Antigua and Barbuda citizenship by investment program will continue accepting new applications until 31 January 2029. Existing applications may be processed until 31 December 2029, with the program officially ending on 1 January 2030.',
        'dominica' => 'The Government of Dominica has announced the closure of its citizenship by investment program from 1 January 2030. New applications will be accepted until 31 January 2029, with application processing continuing until 31 December 2029.',
        'st-lucia' => 'The St Lucia Citizenship by Investment Unit has announced that new applications will be accepted until 31 January 2029. Applications received by then may be processed until 31 December 2029, with the program closing on 1 January 2030. Discussions with the European Commission are continuing.',
    ];
@endphp

<style>
.programme-notice{background:var(--cream);border-bottom:1px solid var(--gold-light);padding:20px 0}
.programme-notice p{max-width:900px;margin:0 auto;color:var(--charcoal);font-size:16px;line-height:1.6;text-align:center}
</style>
<aside class="programme-notice" aria-label="Program update">
    <div class="container">
        <p><strong>Program Update:</strong> {{ $notices[$programme] }}</p>
    </div>
</aside>
