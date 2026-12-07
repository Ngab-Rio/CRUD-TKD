#include <WiFi.h>
#include <HTTPClient.h>
#include <DHT.h>

#define DHT_PIN 15
#define DHT_TYPE DHT22

DHT dht(DHT_PIN, DHT_TYPE);

const char* ssid = "Wokwi-GUEST";
const char* password = "";

const char* serverUrl =
  "https://tkd-crud.vercel.app/monitoring/simpan";

void setup() {
  Serial.begin(115200);

  dht.begin();

  WiFi.begin(ssid, password);

  Serial.print("Menghubungkan WiFi");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi Connected!");
}

void loop() {
  float suhu = dht.readTemperature();
  float kelembapan = dht.readHumidity();

  if (isnan(suhu) || isnan(kelembapan)) {
    Serial.println("Gagal membaca DHT22!");
    delay(5000);
    return;
  }

  Serial.println("\nData Sensor:");
  Serial.print("Suhu: ");
  Serial.println(suhu);

  Serial.print("Kelembapan: ");
  Serial.println(kelembapan);

  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    http.begin(serverUrl);

    http.addHeader(
      "Content-Type",
      "application/x-www-form-urlencoded"
    );

    String payload =
      "suhu=" + String(suhu, 1) +
      "&kelembapan=" + String(kelembapan, 1) +
      "&lokasi=Laboratorium";

    int responseCode = http.POST(payload);

    Serial.print("HTTP Response: ");
    Serial.println(responseCode);

    Serial.println(http.getString());

    http.end();
  }

  delay(5000);
}
