
    <?php
    
    $today = new DateTime('now');
    $timezone = new DateTimeZone('Europe/Rome');
    $today->setTimezone($timezone);
    $hour = $today->format('Hi');
    
    $formatter = new IntlDateFormatter(
      'it_IT',
      IntlDateFormatter::FULL,
      IntlDateFormatter::NONE,
      'Europe/Rome',
      IntlDateFormatter::GREGORIAN,
      'EEEE'
    );
    $giorno_sett = $formatter->format($today);
    
    $ora_check1 = $_ENV['SWITCH_DATA'] ?? '';
    // la trasformo in Datetime per printarla sotto
    $ora_check1_time = DateTime::createFromFormat('Hi', $ora_check1);
    $ora_check2 = $_ENV['SWITCH_DATA_MSG'] ?? '';
    
    // ora per selezionare il giorno dopo
    $switchDataPlus = $_ENV['SWITCH_DATA_PLUS'] ?? '2010';


    if ($hour < $ora_check1){
      $today = $today->modify("-1 day");
      $giorno_sett = $formatter->format($today);
      $nota_data='<font color="#cc0000"> <i class="fa-solid fa-clock-rotate-left"></i> Prima delle ' . $ora_check1_time->format('H:i').' è impostata la data di ieri (<b>'.$giorno_sett.'</b>). Se necessario cliccare sulla data sopra e modificarla.</font>';
    }
    
    if ($hour >= $ora_check1 AND $hour < $ora_check2){
        $nota_data='<font color="#cc0000"> <i class="fa-solid fa-clock-rotate-left"></i> E\' impostata la data di oggi (<b>'.$giorno_sett.'</b>). Se sbagliata cliccare sulla data sopra</font>';
    } 

    if  ($hour > $switchDataPlus){
        $nota_data='<font color="#0000cc"> <i class="fa-solid fa-clock-rotate-left"></i> E\' impostata la data di oggi (<b>'.$giorno_sett.'</b>). Se sbagliata cliccare sulla data sopra</font>';
    }
    

    $data_percorsi = $today;

    ?>