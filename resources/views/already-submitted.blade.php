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
    <p>Je hebt je al aangemeld via dit toestel. Ben jij een ander persoon?</p>
    <a href="{{route('website')}}"><button>Ga verder met mezelf</button></a>
    <a href="{{route('forget')}}"><button>Meld aan als iemand anders</button></a> {{$guest->invitation_slug}}
</body>
</html>