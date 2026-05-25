import requests

url = "http://127.0.0.1:5000/predict"

payload = {
    "features": [2026, 12, 0.45, 55.0, 0.0]
}

response = requests.post(url, json=payload)

if response.status_code == 200:
    print("Response from API:", response.json())
else:
    print("Failed to connect to API")