function odliczanie()
{
	var dzisiaj = new Date();
	
	var godzina = dzisiaj.getHours();
	var godzinaStr = godzina;
	if (godzina<10) godzinaStr = "0"+godzina;
	
	var minuta = dzisiaj.getMinutes();
	var minutaStr = minuta;
	if (minuta<10) minutaStr = "0"+minuta;
	
	var sekunda = dzisiaj.getSeconds();
	var sekundaStr = sekunda;
	if (sekunda<10) sekundaStr = "0"+sekunda;
	
	var clockElement = document.getElementById("clock");
	if (clockElement) {
		clockElement.innerHTML = godzinaStr+":"+minutaStr+":"+sekundaStr;
	}
	
	var greetingElement = document.getElementById("greeting");
	if (greetingElement) {
		var powitanie = "Witaj!";
		if (godzina >= 5 && godzina < 18) {
			powitanie = "Dzień dobry!";
		} else if (godzina >= 18 && godzina < 24) {
			powitanie = "Dobry wieczór!";
		} else {
			powitanie = "Nocna sesja naukowa? 🌙";
		}
		greetingElement.innerHTML = powitanie;
	}
	 
	setTimeout(odliczanie, 1000);
}