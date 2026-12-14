



var week_before=new Date();
week_before.setDate(week_before.getDate() - 7);



var today = new Date();
var oraSwitch = parseInt(SWITCH_DATA_PLUS.substring(0, 2), 10);
var minutiSwitch = parseInt(SWITCH_DATA_PLUS.substring(2, 4), 10);

var endDate = new Date(today);

if (
    today.getHours() > oraSwitch ||
    (today.getHours() === oraSwitch && today.getMinutes() >= minutiSwitch)
) {
    endDate.setDate(endDate.getDate() + 1);
}



$('#js-date3').datepicker({
      format: 'dd/mm/yyyy',
      todayBtn: "linked", // in conflitto con startDate
      endDate: endDate,
      startDate: week_before,
      language:'it', 
      autoclose: true
  });


  //$('#myIframe').attr('src', "https://expo.wingsoft.it/amiu/webapp/indexdesk.php?operatore=0170"); 
 
  
// carico la data all'avvio
$(document).ready(function() {
    //cambiata_data($('#js-date3').val());
    //cambiata_ut($('#ut0').val());
    cambiata_data($('#js-date3').val(), function() {
      cambiata_ut($('#ut0').val());
    });  
});