<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        * {
            font-family: 'Francisco Display Pro', sans-serif;
        }

        .content {
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
            max-width: 500px;
            margin: 0 auto;
            text-align: center;
        }

        .illustration {
            width: 280px;
            height: auto;
            margin-bottom: 24px;
            max-width: 100%;
        }

        .title {
            margin: 0;
        }

        .description {
            margin: 0;
            color: #6e6e6e;
        }

        .screen {
            min-height: 100vh;
            display: grid;
            align-content: center;
        }
    </style>
</head>

<body>
    <div class="screen">
        <div class="content">
            <img src="{{ asset('img/empty.svg') }}" class="illustration">
            <h2 class="title">Cannot Download Request</h2>
            <p class="description">
                The budget request must first be approved by both the creator and the owner before it can be
                downloaded.
            </p>
        </div>
    </div>
</body>

</html>
