<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Zwelix trouwt ☼ rsvp</title>
</head>
<body>
    <h1>Zwelixtrouwt.nl</h1>
    <a href="{{route('welcome')}}">terug</a>
    <p>Na de intro, kom je terecht op deze pagina.</p>
    <p>Als je hier binnenkomt zonder uitnodigingslink, kan je enkel binnen via een eerder opgegeven e-mailadres.</p>
    @if ($guest && $invitation)
        <p>Jij hebt een uitnodiging gekregen - PROFICIAT - ...
        <br>... met dees achtevoegsel → <b>/{{$guest->invitation_slug}}</b></p>
        <form action="/rsvp/antwoord" method="post">
            @csrf
            <label for="first-name">Voornaam: </label><br>
            <input type="text" name="first_name" id="first-name" placeholder="bv. Felix" required value="{{ old('first_name') }}"><br>
            <label for="last-name">Achternaam: </label><br>
            <input type="text" name="last_name" id="last-name" placeholder="bv. Kalala" required value="{{ old('last_name') }}"><br>
            <label for="email">E-mailadres (2x)</label><br>
            <input type="email" name="email" id="email" placeholder="e-mailadres" required value="{{ old('email') }}"><br>
            <input type="email" name="email_confirmation" id="email-confirmation" placeholder="e-mailadres herhalen" required value="{{ old('email_confirmation') }}">
            <br>
            <label>Ceremonie (datum + uur): </label><br>
            <input type="radio" name="coming_to_option_1" id="option1yes" value="1"><label for="option1yes">ik kom</label>
            <input type="radio" name="coming_to_option_1" id="option1no" value="0" required><label for="option1no">ik kom niet</label>
            <input type="radio" name="coming_to_option_1" id="option1maybe" value="" disabled><label for="option1maybe">misschien</label>
            <br>
            <label>Diner (datum + uur): </label><br>
            <input type="radio" name="coming_to_option_2" id="option2yes" value="1"><label for="option2yes">ik kom</label>
            <input type="radio" name="coming_to_option_2" id="option2no" value="0" required><label for="option2no">ik kom niet</label>
            <input type="radio" name="coming_to_option_2" id="option2maybe" value="" disabled><label for="option2maybe">misschien</label>
            <br>
            <label>Trouwdiner (datum + uur): </label><br>
            <input type="radio" name="coming_to_option_3" id="option3yes" value="1"><label for="option3yes">ik kom</label>
            <input type="radio" name="coming_to_option_3" id="option3no" value="0" required><label for="option3no">ik kom niet</label>
            <input type="radio" name="coming_to_option_3" id="option3maybe" value="" disabled><label for="option3maybe">misschien</label>
            <br>
            <label>Feest (datum + uur): </label><br>
            <input type="radio" name="coming_to_option_4" id="option4yes" value="1"><label for="option4yes">ik kom</label>
            <input type="radio" name="coming_to_option_4" id="option4no" value="0" required><label for="option4no">ik kom niet</label>
            <input type="radio" name="coming_to_option_4" id="option4maybe" value="" disabled><label for="option4maybe">misschien</label>
            <br>
            <button type="submit">Indienen</button>
            @if(session('error'))
                <p>
                    {{ session('error') }}
                </p>
            @endif

            <!-- Validation errors -->
            @if($errors->any())
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </form>
    @endif
    <h3>Ik heb mij al aangemeld</h3>
    <form action="{{ route('signin') }}" method="POST">
        @csrf
        <input type="text" name="first_name" placeholder="voornaam" required>
        <input type="email" name="email" id="email" placeholder="e-mailadres" required>
        <button type="submit">ga verder</button>
        <a href="mailto:gustave.curtil@tutanota.com">Geraak je niet binnen?</a>
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</body>
</html>