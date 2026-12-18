var enviroProject = document.getElementById("url_akses");
var url_akses = enviroProject.value;
var mac = document.getElementById("mac").value;
var sseUrl = `https://core.solar-archipelago.id/sse/getEnviro/${url_akses}`;
if (enviroProject.dataset.enviroUrl) {
  const formatSensorValue = (value, unit, divisor = 1) =>
    Number.isFinite(value) ? Math.round(value / divisor) + " " + unit : "—";

  async function refreshVolexWeather() {
    try {
      const response = await fetch(enviroProject.dataset.enviroUrl);
      if (!response.ok) return;

      const reading = await response.json();
      document.getElementById("env_irradiance").innerText =
        formatSensorValue(reading?.solarradiation, "W/m²");
      document.getElementById("env_wind").innerText =
        formatSensorValue(reading?.windspeedmph, "m/sec", 2.236936);
      document.getElementById("env_temp").innerText =
        formatSensorValue(reading?.temperature_celsius, "°C");
    } catch {
      // Keep the last readings until the next successful refresh.
    } finally {
      setTimeout(refreshVolexWeather, 5000);
    }
  }

  refreshVolexWeather();
} else if (mac) {
  var sourceCuaca = new EventSource(sseUrl);
  sourceCuaca.onmessage = function (event) {
    var response = event.data;
    response = JSON.parse(response);

    const dateString = response.date;
    const dateObject = new Date(dateString);

    // Mengambil jam dan menit dari objek Date
    const hours = dateObject.getHours();
    const minutes = dateObject.getMinutes();

    var env_wind = Number(response.windspeedmph);
    env_wind_msec = env_wind / 2.236936;
    env_wind_msec = Math.round(env_wind_msec);

    // Membuat string dengan format "HH:mm"
    const formattedTime = `${String(hours).padStart(2, "0")}:${String(
      minutes
    ).padStart(2, "0")}`;


    // celsius = ((fahrenheit - 32) * 5) / 9;
    // celsius = Math.round(celsius);

    document.getElementById("env_wind").innerText = env_wind_msec + " m/sec";
    // document.getElementById("env_humidity").innerText =response.humidity + " %";
    
    let temp = response.tempf;

    // cek kosong dulu
    if (temp === null || temp === undefined || temp === "" || temp === "-") {
        document.getElementById("env_temp").innerText = "-";
    } else {

        temp = Number(temp);

        // kalau lebih dari 45 berarti fahrenheit
        if (temp > 45) {
            temp = (temp - 32) * 5 / 9;
        }

        // pembulatan
        temp = Math.round(temp);

        document.getElementById("env_temp").innerText = temp + " °C";
    }
    // document.getElementById("env_date").innerText = formattedTime + " WIB";
    document.getElementById("env_irradiance").innerText =
      Math.round(Number(response.solarradiation)) + " w/m2";
    // document.getElementById("env_uv").innerText =
    //   response.uv != null ? response.uv : "- | -";
    // document.getElementById("env_date").innerText =
    //   "Last update : " + formattedTime;
    // document.getElementById("module_temp").innerText =
    //   Math.round(response.module_temp) + " °C";
  };
} else {
  // Kalo dia ga dipake sensor weather, ambil datanya dari tbl_detail_cuaca yg terakhir
  var sourceCuaca = new EventSource(sseUrl);

  sourceCuaca.onmessage = function (event) {
    var response = event.data;
    response = JSON.parse(response);
    if (response) {
      const dateString = response.date;
      const dateObject = new Date(dateString);

      // Mengambil jam dan menit dari objek Date
      const hours = dateObject.getHours();
      const minutes = dateObject.getMinutes();

      // Membuat string dengan format "HH:mm"
      const formattedTime = `${String(hours).padStart(2, "0")}:${String(
        minutes
      ).padStart(2, "0")}`;

        var env_wind = Number(response.windspeedmph);
        env_wind_msec = env_wind / 2.236936;
        env_wind_msec = Math.round(env_wind_msec);
    
        document.getElementById("env_wind").innerText = env_wind_msec + " m/sec";

        let temp = response.tempf;

        // cek kosong dulu
        if (temp === null || temp === undefined || temp === "" || temp === "-") {
            document.getElementById("env_temp").innerText = "-";
        } else {

            temp = Number(temp);

            // kalau lebih dari 45 berarti fahrenheit
            if (temp > 45) {
                temp = (temp - 32) * 5 / 9;
            }

            // pembulatan
            temp = Math.round(temp);

            document.getElementById("env_temp").innerText = temp + " °C";
        }
    //   document.getElementById("env_date").innerText = formattedTime + " WIB";
      document.getElementById("env_irradiance").innerText =
        Math.round(response.solarradiation) + " w/m2";
    //   document.getElementById("module_temp").innerText =
    //     Math.round(response.module_temp) + " °C";
    } else {
      document.getElementById("env_temp").innerText = "-";
      document.getElementById("env_date").innerText = "-";
      document.getElementById("env_irradiance").innerText = "-";
    //   document.getElementById("module_temp").innerText = "-";
    }
  };
}
