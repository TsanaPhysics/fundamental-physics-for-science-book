import urllib.request
import json

try:
    with urllib.request.urlopen("http://127.0.0.1:11434/api/tags") as response:
        data = json.loads(response.read().decode())
        print("Models available:")
        for model in data.get("models", []):
            print(f"- {model['name']}")
except Exception as e:
    print(f"Error querying Ollama API: {e}")
