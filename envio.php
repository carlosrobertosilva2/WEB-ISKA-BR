<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>FGKBT</title>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content=7;url="http://www.fgkbt.com.br">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="MAis que uma federação, a casa do American Kickboxing." />
    <meta name="keywords" content="US Open, ISKA, KickBoxing, PKA, American Kickboxing, FGKBT, fgkbt, federacao, federacao goias, federacao DF, kickboxing DF, Kickboxing Goias, Open Goiano, federacao goiana de kickboxing, sempre em pe, CBKBT, Bill Wallace, Chuck Norris, Carlos Silva, Ricardo Arrais" />
    <meta name="author" content="F.G.K.B.T" />
    <meta name="robots" content="index, follow">
    <meta name="revisit-after" content="1 day">
    <meta name="language" content="Portuguese">
    <link href="css/style.css" rel="stylesheet" rel="stylesheet">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,600,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    <div class="col-12 col-md-6 mx-auto text-center fraseconceito">
        <h2>
            Obrigado <?php echo $name; ?>!
        </h2>
        <p>A sua mensagem foi enviada para os nossos Diretores e em breve estraremos em contato.</p>
        <p style="font-size:13px;">Você será redirecionado em segundos...</p>
        <p><img src="https://www.fgkbt.com.br/img/logosixpassemail.jpg" alt="fgkbt" height="70" /></p>
    </div>
    <?php
    
    // Aqui simplesmente estou pegando os input do formulário via post
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $assunto = $_POST["assunto"];
    $mensagem = $_POST["mensagem"];
    
    $texto = "<table width='100%' cellspacing='0' cellpadding='0'>
        <tbody>
            <tr>
                <td valign='top'>
                    <table cellspacing='0' cellpadding='0' align='center'>
                        <tbody>
                            <tr>
                                <td style='background-color: rgb(247, 247, 247);' bgcolor='#f7f7f7' align='center'>
                                    <table style='background-color: transparent;' width='600' cellspacing='0' cellpadding='0' align='center'>
                                        <tbody>
                                            <tr>
                                                <td align='left'>
                                                    <!--[if mso]><table width='580'><tr><td width='280' valign='top'><![endif]-->
                                                    <table cellspacing='0' cellpadding='0' align='left'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='280' align='left'>
                                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='left'>
                                                                                    <p style='color: #a9a9a9; font-size: 15px; padding: 2px 15px; font-family: arial;'></p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <!--[if mso]></td><td width='20'></td><td width='280' valign='top'><![endif]-->
                                                    <table class='es-right' cellspacing='0' cellpadding='0' align='right'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='280' align='left'>
                                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='right' style='border-radius: 12px;'>
                                                                                    <p style='color: #a9a9a9; font-size: 15px; padding: 2px 15px; font-family: arial;'>Uma nova experiência!</p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <!--[if mso]></td></tr></table><![endif]-->
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table cellspacing='0' cellpadding='0' align='center'>
                        <tbody>
                            <tr>
                                <td align='center'>
                                    <table width='600' cellspacing='0' cellpadding='0' align='center'>
                                        <tbody>
                                            <tr>
                                                <td align='left'>
                                                    <table cellpadding='0' cellspacing='0' width='100%'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='560' align='center' valign='top'>
                                                                    <table cellpadding='0' cellspacing='0' width='100%'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='center' style='padding: 30px 20px;'>
                                                                                    <a target='_blank' href='https://fgkbt.com.br'> <img src='https://www.fgkbt.com.br/img/logosixpassemail.jpg' alt='Fgkbt' style='display: block;' height='50'> </a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table cellpadding='0' cellspacing='0' align='center'>
                        <tbody>
                            <tr>
                                <td align='center'>
                                    <table bgcolor='#ffffff' align='center' cellpadding='0' cellspacing='0' width='600'>
                                        <tbody>
                                            <tr>
                                                <td align='left'>
                                                    <table cellpadding='0' cellspacing='0' width='100%'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='600' align='center' valign='top'>
                                                                    <table cellpadding='0' cellspacing='0' width='100%'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='center' >
                                                                                    <a target='_blank'> <img src='https://www.fgkbt.com.br/img/heademail.jpg' alt='' style='display: block;' width='600'> </a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table cellspacing='0' cellpadding='0' align='center'>
                        <tbody>
                            <tr>
                                <td align='center'>
                                    <table style='border-left:1px solid transparent;border-right:1px solid transparent;border-top:1px solid transparent;border-bottom:1px solid transparent;' width='600' cellspacing='0' cellpadding='0' bgcolor='#ffffff' align='center'>
                                        <tbody>
                                            <tr>
                                                <td align='left'>
                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='558' align='left'>
                                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='left'>
                                                                                    <p style='color: #696969; font-family: arial; font-size: 22px;'>Olá $nome,</p>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <p style='font-size: 19px; font-family: arial; color: #696969;'>
                                                                                        Obrigado pelo contato com a SIXPASS.
                                                                                    </p>
                                                                                    <p style='font-size: 19px; font-family: arial; color: #696969;'>
                                                                                        A sua mensagem foi enviada para o nosso time de especialista e em breve estraremos em contato.
                                                                                    </p>
                                                                                    <br />
                                                                                    <p style='font-size: 17px; font-family: arial; color: #696969;'>
                                                                                        <b>ASSUNTO</b>
                                                                                    </p>
                                                                                    <p style='font-size: 18px; padding-bottom: 10px; font-family: arial; color: #696969;'>
                                                                                        $assunto
                                                                                    </p>
                                                                                    <p style='font-size: 17px; font-family: arial; color: #696969;'>
                                                                                        <b>MENSAGEM</b>
                                                                                    </p>
                                                                                    <p style='font-size: 18px; padding-bottom: 10px; font-family: arial; color: #696969;'>
                                                                                        $mensagem
                                                                                    </p>
                                                                                    <p style='font-size: 17px; font-family: arial; color: #696969;'>
                                                                                        <b>E-MAIL DE CONTATO</b>
                                                                                    </p>
                                                                                    <p style='font-size: 18px; padding-bottom: 10px; font-family: arial; color: #696969;'>
                                                                                        $email
                                                                                    </p>
                                                                                    <p style='font-size: 17px; font-family: arial; color: #696969;'>
                                                                                        <b>CELULAR</b>
                                                                                    </p>
                                                                                    <p style='font-size: 18px; padding-bottom: 10px; font-family: arial; color: #696969;'>
                                                                                        $telefone
                                                                                    </p>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td align='center' style='font-family: arial; font-size: 17px; padding: 20px;'>
                                                                                    <br />
                                                                                    <p>Qualquer dúvida, estamos à disposição.</p>
                                                                                    <p style='margin: 5px; font-family: arial; color: #696969;'>Um abraço,</p>
                                                                                    <p style='margin: 5px; font-family: arial; color: #696969;'>Sixpass entretenimento ltda.</p><br /><br />
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table cellspacing='0' cellpadding='0' align='center'>
                        <tbody>
                            <tr> </tr>
                            <tr>
                                <td style='background-color: rgb(247, 247, 247);' bgcolor='#f7f7f7' align='center'>
                                    <table width='600' cellspacing='0' cellpadding='0' align='center'>
                                        <tbody>
                                            <tr>
                                                <td align='left'>
                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                        <tbody>
                                                            <tr>
                                                                <td width='560' valign='top' align='center' style='padding:10px;'>
                                                                    <table width='100%' cellspacing='0' cellpadding='0'>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td align='center'>
                                                                                    <h3 style='line-height: 100%; font-size: 18px; font-family: arial;'>Vamos nos socializar</h3>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td align='center'>
                                                                                    <table cellspacing='0' cellpadding='0'>
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td style='padding:5px;' valign='top' align='center'>
                                                                                                    <a href='https://www.facebook.com/iskagoias/'><img title='Facebook' src='https://www.fgkbt.com.br/img/icoface.png' alt='Fb' width='40' height='40'></a>
                                                                                                </td>
                                                                                                <td style='padding:5px;' valign='top' align='center'>
                                                                                                    <a href='https://www.instagram.com/kickboxing_go/' target='_blank'><img title='Instagram' src='https://www.fgkbt.com.br/img/icoinsta.png' alt='Ig' width='40' height='40'></a>
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td style='font-family: arial; padding: 5px 25px; font-size: 14px;' align='center'>
                                                                                    <p>Em caso de qualquer dúvida, fique à vontade para responder esse email ou nos contatar.</p>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>";
                
    //  Aqui envio o primeiro e-mail para o administrador
    $emailDestino = "presidencia@fgkbt.com.br";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=utf-8\r\n";
    $headers .= "From:" . $email . "\r\n";
    mail($emailDestino, 'FGKBT', $texto, $headers);
    
    // Aqui envio o primeiro email para o cliente
    $headers2 = "MIME-Version: 1.0\r\n";
    $headers2 .= "Content-Type: text/html; charset=utf-8\r\n";
    $headers2 .= "From: presidencia@fgkbt.com.br \r\n";
    mail($email, 'FGKBT', $texto, $headers2);
    
    //REDIRECIONO PARA PAGINA CONTATO.PHP
    //print '<script>location.href= "https://www.fgkbt.com.br/contato.php";</script>';
    
    ?>

</body>
</html>