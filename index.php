<?php
session_start();

if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [
        ['sender' => 'bot', 'message' => 'Përshëndetje! Unë jam asistenti virtual i shkollës "Kolin Gjoka". Si mund t\'ju ndihmoj sot? (Mund të pyesni për: pushime, aktivitete, bashkëpunime)']
    ];
}

$request_method = $_SERVER['REQUEST_METHOD'] ?? '';

if ($request_method == 'POST' && isset($_POST['user_message']) && !empty(trim($_POST['user_message']))) {
    $user_message = trim($_POST['user_message']);
    $lowercase_msg = strtolower($user_message);
    $bot_reply = "";

    if (strpos($lowercase_msg, 'pushim') !== false || strpos($lowercase_msg, 'feste') !== false || strpos($lowercase_msg, 'kalendari') !== false || strpos($lowercase_msg, 'data') !== false || strpos($lowercase_msg, '2026') !== false) {
        
        $bot_reply = "<strong>Kalendari i Pushimeve Zyrtare 2026:</strong><br><br>" .
                     "• 1 dhe 2 Janar (Enjte, Premte) – Festat e Vitit të Ri<br>" .
                     "• 14 Mars (Shtunë) – Dita e Verës *<br>" .
                     "• 22 Mars (Diel) – Dita e Sulltan Nevruzit *<br>" .
                     "• 30 Mars (Hënë) – Fita Bajrami (Bajrami i Madh)<br>" .
                     "• 5 Prill (Diel) – Pashkët Katolike *<br>" .
                     "• 12 Prill (Diel) – Pashkët Ortodokse *<br>" .
                     "• 1 Maj (Premte) – Dita Ndërkombëtare e Punonjësve<br>" .
                     "• 6 Qershor (Shtunë) – Kurban Bajrami *<br>" .
                     "• 5 Shtator (Shtunë) – Dita e Shenjtërimit të Nënë Terezës *<br>" .
                     "• 28 Nëntor (Shtunë) – Dita e Pavarësisë *<br>" .
                     "• 29 Nëntor (Diel) – Dita e Çlirimit *<br>" .
                     "• 8 Dhjetor (Martë) – Dita Kombëtare e Rinisë<br>" .
                     "• 25 Dhjetor (Premte) – Krishtlindjet<br><br>" .
                     "<em>* Shënim: Për festat që qëllojnë në ditë fundjave (e shtunë ose e diel), pushimi transferohet dhe merret ditën e hënë pasardhëse.</em>";
    } 
    elseif (strpos($lowercase_msg, 'aktivitet') !== false || strpos($lowercase_msg, 'projekt') !== false) {
        $bot_reply = "Në shkollën tonë zhvillohen aktivitete të shumta si: Panairi i Biznesit, Ditët e Hapura dhe projekte të tjera të ndryshme. Aktivitetet më të fundit postohen gjithashtu në faqen tonë zyrtare në Facebook/Instagram.";
    } 
    elseif (strpos($lowercase_msg, 'bashkepunim') !== false || strpos($lowercase_msg, 'partner') !== false || strpos($lowercase_msg, 'biznes') !== false) {
        $bot_reply = "Shkolla 'Kolin Gjoka' bashkëpunon ngushtë me biznese lokale dhe organizata ndërkombëtare si Erasmus+ për të siguruar praktika profesionale për nxënësit tanë, veçanërisht në profilet e Hoteleri-Turizmit, TI-së dhe Ekonomisë.";
    } 
    elseif (strpos($lowercase_msg, 'tung') !== false || strpos($lowercase_msg, 'pershendetje') !== false || strpos($lowercase_msg, 'hi') !== false) {
        $bot_reply = "Përshëndetje! Unë jam këtu për t'ju informuar mbi pushimet zyrtare, aktivitetet ose bashkëpunimet e shkollës. Çfarë dëshironi të dini?";
    } 
    else {
        $bot_reply = "Më vjen keq, nuk e kuptova pyetjen. Mund të më pyesni për: 'pushime zyrtare', 'aktivitete' ose 'bashkëpunime'.";
    }

    $_SESSION['chat_history'][] = ['sender' => 'user', 'message' => htmlspecialchars($user_message)];
    $_SESSION['chat_history'][] = ['sender' => 'bot', 'message' => $bot_reply];
    
    header("Location: index.php");
    exit();
}

if (isset($_POST['clear_chat'])) {
    unset($_SESSION['chat_history']);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Sekretaria - Kolin Gjoka</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .chat-container {
            background: white;
            width: 480px;
            height: 600px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header form button {
            background: transparent;
            border: 1px solid white;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .chat-header form button:hover {
            background: white;
            color: #007bff;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message {
            max-width: 80%;
            padding: 12px;
            border-radius: 8px;
            line-height: 1.4;
            font-size: 0.95rem;
        }

        .bot {
            background-color: #e9ecef;
            color: #333;
            align-self: flex-start;
            border-top-left-radius: 0;
        }

        .user {
            background-color: #007bff;
            color: white;
            align-self: flex-end;
            border-top-right-radius: 0;
        }

        .chat-footer {
            padding: 15px;
            background: white;
            border-top: 1px solid #e9ecef;
        }

        .chat-footer form {
            display: flex;
            gap: 10px;
        }

        .chat-footer input[type=text] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            outline: none;
        }

        .chat-footer input[type=text]:focus {
            border-color: #007bff;
        }

        .chat-footer input[type=submit] {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .chat-footer input[type=submit]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="chat-container">

    <div class="chat-header">
        <span>Sekretaria "Kolin Gjoka"</span>
        <form method="POST">
            <button type="submit" name="clear_chat">Fshi Bisedën</button>
        </form>
    </div>

    <div class="chat-box" id="chatBox">
        <?php foreach ($_SESSION['chat_history'] as $chat): ?>
            <div class="message <?php echo $chat['sender']; ?>">
                <?php echo $chat['message']; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="chat-footer">
        <form method="POST">
            <input type="text" name="user_message" placeholder="Shkruani pyetjen tuaj këtu..." required autocomplete="off">
            <input type="submit" value="Dërgo">
        </form>
    </div>

</div>

<script>
    var chatBox = document.getElementById("chatBox");
    chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>