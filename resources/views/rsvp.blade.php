<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="stylesheet" href="{{asset('css/rsvp.css')}}">
    <title>Zwelix trouwt ♥ rsvp</title>
</head>
<body>
    <main>
        <section>
            <h1>RSVP</h1>
            <p><a href="{{route('welcome')}}">terug naar startpagina</a></p>
            <br>
            @if ($guest && $invitation)
            <h3>Graag een antwoord</h3>
            <form action="/rsvp/antwoord" method="post">
                @csrf
                <label for="first-name">Voornaam: </label>
                <input type="text" name="first_name" id="first-name" placeholder="bv. Felix" required value="{{ old('first_name') }}">
                <label for="last-name">Achternaam: </label>
                <input type="text" name="last_name" id="last-name" placeholder="bv. Kalala" required value="{{ old('last_name') }}">
                <label for="email">E-mailadres (2x)</label>
                <input type="email" name="email" id="email" required value="{{ old('email') }}">
                <input type="email" name="email_confirmation" id="email-confirmation" required value="{{ old('email_confirmation') }}">
                
                <label>Ceremonie (datum + uur): </label>
                <label for="option1yes"><input type="radio" name="coming_to_option_1" id="option1yes" value="1" {{ old('coming_to_option_1') == '1' ? 'checked' : '' }}>ik kom</label>
                <label for="option1no"><input type="radio" name="coming_to_option_1" id="option1no" value="0" required {{ old('coming_to_option_1') == '0' ? 'checked' : '' }}>ik kom niet</label>
                
                <label>Diner (datum + uur): </label>
                <label for="option2yes"><input type="radio" name="coming_to_option_2" id="option2yes" value="1" {{ old('coming_to_option_2') == '1' ? 'checked' : '' }}>ik kom</label>
                <label for="option2no"><input type="radio" name="coming_to_option_2" id="option2no" value="0" {{ old('coming_to_option_2') == '0' ? 'checked' : '' }} required>ik kom niet</label>
                
                <label>Trouwdiner (datum + uur): </label>
                <label for="option3yes"><input type="radio" name="coming_to_option_3" id="option3yes" value="1" {{ old('coming_to_option_3') == '1' ? 'checked' : '' }}>ik kom</label>
                <label for="option3no"><input type="radio" name="coming_to_option_3" id="option3no" value="0" {{ old('coming_to_option_3') == '0' ? 'checked' : '' }} required>ik kom niet</label>
                
                <label>Feest (datum + uur): </label>
                <label for="option4yes"><input type="radio" name="coming_to_option_4" id="option4yes" value="1" {{ old('coming_to_option_4') == '1' ? 'checked' : '' }}>ik kom</label>
                <label for="option4no"><input type="radio" name="coming_to_option_4" id="option4no" value="0" {{ old('coming_to_option_4') == '0' ? 'checked' : '' }} required>ik kom niet</label>
                
                <label for="allergens">Allergenen of andere dingen: </label>
                <textarea name="allergens" id="allergens" cols="30" rows="10">{{ old('allergens')}}</textarea>
                @if(session('error'))
                        <p class="error">
                            {{ session('error') }}
                        </p>
                    @endif

                    <!-- Validation errors -->
                    @if($errors->any())
                        <ul class="error">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                <button type="submit">Indienen</button>
            </form>
            @endif
            <br>
            <h3>Ik heb mij al is aangemeld</h3>
            <br>
            <form action="{{ route('signin') }}" method="POST">
                @csrf
                <input type="text" name="first_name" placeholder="voornaam" required>
                <input type="email" name="email" id="email" placeholder="e-mailadres" required>
                <label for="aangemeld"><input type="checkbox" name="aangemeld" id="aangemeld" required>Ik heb mij al aangemeld</label>
                <button type="submit">ga verder</button>
                <p style="font-size: 0.9rem">Geraak je niet binnen? Contacteer
                    <br><a href="mailto:gustave.curtil@tutanota.com">gustave.curtil@tutanota.com</a></p>
                @if($errors->any())
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </form>
        </section>
    </main>
</body>
</html>