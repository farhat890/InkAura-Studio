from pathlib import Path
from huggingface_hub import InferenceClient
import os

env_file = Path(__file__).resolve().parent / ".env"
for line in env_file.read_text(encoding="utf-8").splitlines():
    if line.startswith("HF_TOKEN="):
        os.environ["HF_TOKEN"] = line.split("=", 1)[1].strip().strip('"').strip("'")
        break

token = os.environ.get("HF_TOKEN")
if not token:
    raise SystemExit("HF_TOKEN missing from .env")

client = InferenceClient(api_key=token)
image = client.text_to_image(
    "Minimal luxury calligraphy concept, black background, elegant gold ink, thin gold border",
    model="black-forest-labs/FLUX.1-schnell"
)
image.save(Path(__file__).resolve().parent / "hf-image-test.png")
print("IMAGE CREATED: hf-image-test.png")
