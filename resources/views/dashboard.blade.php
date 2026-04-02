<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Zwelix trouwt ♥ ja</title>
</head>
<body>
    <h1>Zwelixtrouwt.nl</h1>
    <form action="{{'logout'}}" method="POST">@csrf <a href="{{'welcome'}}">www.zwelix.nl</a> @auth| <a href="{{'website'}}">www.zwelix.nl/website</a>  |  <button type="submit">uitmelden</button>@endauth</form>
    
    @auth 
    <h3>Uitnodigingslinken</h3>
    <p>Voor dit: {{ url('speciale-uitnodiging-voor-jou') }}</p>
    <p>Voor dateen: {{ url('een-uitnodiging-voor-een-trouwfeest') }}</p>
    <p>Voor datander: {{ url('feest-feest-feest-feest') }}</p>
    
    <h3>Filters</h3>
    <form action="/filter">
        @csrf
        <label>Komen voor optie 1:</label><br>
        <input type="radio" name="option_1" id="option_1_yes" value="yes"><label for="option_1_yes">Vooral wel</label>
        <input type="radio" name="option_1" id="option_1_neutral" value="neutral" checked><label for="option_1_neutral">Neutraal</label>
        <input type="radio" name="option_1" id="option_1_no" value="no"><label for="option_1_no">Vooral niet</label>
        <br>
        <label>Komen voor optie 2:</label><br>
        <input type="radio" name="option_2" id="option_2_yes" value="yes"><label for="option_2_yes">Vooral wel</label>
        <input type="radio" name="option_2" id="option_2_neutral" value="neutral" checked><label for="option_2_neutral">Neutraal</label>
        <input type="radio" name="option_2" id="option_2_no" value="no"><label for="option_2_no">Vooral niet</label>
        <br>
        <label>Komen voor optie 3:</label><br>
        <input type="radio" name="option_3" id="option_3_yes" value="yes"><label for="option_3_yes">Vooral wel</label>
        <input type="radio" name="option_3" id="option_3_neutral" value="neutral" checked><label for="option_3_neutral">Neutraal</label>
        <input type="radio" name="option_3" id="option_3_no" value="no"><label for="option_3_no">Vooral niet</label>
        <br>
        <label>Komen voor optie 4:</label><br>
        <input type="radio" name="option_4" id="option_4_yes" value="yes"><label for="option_4_yes">Vooral wel</label>
        <input type="radio" name="option_4" id="option_4_neutral" value="neutral" checked><label for="option_4_neutral">Neutraal</label>
        <input type="radio" name="option_4" id="option_4_no" value="no"><label for="option_4_no">Vooral niet</label>
        <p>Alles zien = alles op neutraal.</p>
        <button type="submit">Filter gastenlijst</button>
    </form>
    <h3>Groepering van alle e-mailadressen</h3>
    <p>... zodat jullie die gemakkelijk kunnen kopiëeren (per filter)</p>
    @foreach ($guests as $guest)
        <a href="mailto:{{$guest->email}}">{{$guest->email}}</a>, 
    @endforeach
    <h3>Overzicht</h3>
    <p>Van meest recentelijk aangemaak/geupdated naar oud</p>
    <section class="overview" style="display: flex; flex-wrap: wrap">
        @foreach ($guests as $guest)
            <div style="margin-right: 1rem">
                <ul style="padding-left: 0rem; list-style-position: inside; list-style:none">
                    <li><b>{{$guest->first_name}} {{$guest->last_name}}</b></li>
                    <li><a href="mailto:{{$guest->email}}">{{$guest->email}}</a></li>
                    <li>type: /{{$guest->invitation_slug}}</li>
                    <li>komt voor optie 1: @if ($guest->coming_to_option_1 === 1) ja @elseif ($guest->coming_to_option_1 === 0) nee @else was geen optie @endif</li>
                    <li>komt voor optie 2: @if ($guest->coming_to_option_2 === 1) ja @elseif ($guest->coming_to_option_2 === 0) nee @else was geen optie @endif</li>
                    <li>komt voor optie 3: @if ($guest->coming_to_option_3 === 1) ja @elseif ($guest->coming_to_option_3 === 0) nee @else was geen optie @endif</li>
                    <li>komt voor optie 4: @if ($guest->coming_to_option_4 === 1) ja @elseif ($guest->coming_to_option_4 === 0) nee @else was geen optie @endif</li>
                    <li>Allergenen: {{$guest->allergens}}</li>
                </ul>                
            </div>

        @endforeach        
    </section>
    @else
    <h3>Aanmelden</h3>
    <form action="/login" method="post">
        @csrf
        <input type="text" name="name" placeholder="naam">
        <input type="password" name="password" id="password" placeholder="wachtwoord">
        <button type="submit">Welkom</button>
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
    @endauth
</body>
</html>