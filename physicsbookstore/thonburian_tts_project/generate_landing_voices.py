import os
import torch
from flowtts.inference import FlowTTSPipeline, ModelConfig, AudioConfig
from pydub import AudioSegment

# Check if Apple Silicon MPS is available, else CPU
device = "mps" if torch.backends.mps.is_available() else "cpu"
print(f"Using device: {device}")

# 1. Configure the model
model_config = ModelConfig(
    language="th",
    model_type="F5",
    checkpoint="hf://biodatlab/ThonburianTTS/megaF5/mega_f5_last.safetensors",
    vocab_file="hf://biodatlab/ThonburianTTS/megaF5/mega_vocab.txt",
    vocoder="vocos",
    device=device
)

# 2. Configure audio settings (Setting speed to 0.8)
audio_config = AudioConfig(
    silence_threshold=-45,
    cfg_strength=2.5,
    speed=0.8
)

# 3. Initialize pipeline
print("Loading ThonburianTTS Pipeline...")
pipeline = FlowTTSPipeline(model_config=model_config, audio_config=audio_config)

# Ensure output directory exists
os.makedirs("../assets/audio", exist_ok=True)

# Central
print("\n--- Generating voice for: Central ---")
pipeline(
    text="สวัสดีครับ ผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือชุดฟิสิกส์พื้นฐาน ตอนนี้มีหนังสือให้เลือกครบ 6 เล่มแล้วครับ ทั้งภาษาไทย อังกฤษ และจีน ถามผมได้เลยว่าอยากรู้อะไรเกี่ยวกับหนังสือ เช่น แนะนำเล่มที่เหมาะกับสาขาวิชา วิธีดาวน์โหลด หรือวิธีอ่านออนไลน์ครับ",
    ref_voice="ref_samples/voice_sample_2.wav",
    ref_text="สวัสดีครับ ยินดีที่ได้รู้จัก วันนี้ผมทดสอบโคลนนิ่งระบบเสียงภาษาไทยครับ",
    output_file="../assets/audio/landing_voice_guide.wav"
)
print("Saved landing_voice_guide.wav")

# Isan (Generate and auto-trim 8 seconds)
print("\n--- Generating voice for: Isan ---")
pipeline(
    text="สวัสดีครับผม ผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือชุดฟิสิกส์พื้นฐาน ตอนนี้มีหนังสือครบ 6 เล่มแล้วเด้อครับ ทั้งภาษาไทย อังกฤษ และจีน ถามข่อยได้เลยเด้อครับว่าอยากรู้อะไรเกี่ยวกับหนังสือ เช่น แนะนำเล่มที่เหมาะกับสาขาวิชา วิธีดาวน์โหลด หรือวิธีอ่านออนไลน์เด้อครับ",
    ref_voice="ref_samples/voice_sample_1.wav",
    ref_text="สวัสดีครับ ยินดีที่ได้รู้จัก",
    output_file="../assets/audio/landing_voice_guide_isan.wav"
)
print("Trimming first 8 seconds of Isan audio...")
if os.path.exists("../assets/audio/landing_voice_guide_isan.wav"):
    audio = AudioSegment.from_wav("../assets/audio/landing_voice_guide_isan.wav")
    if len(audio) > 8000:
        trimmed = audio[8000:]
        trimmed.export("../assets/audio/landing_voice_guide_isan.wav", format="wav")
        print("Successfully trimmed and saved landing_voice_guide_isan.wav")
    else:
        print("Warning: Isan audio is too short to trim 8 seconds.")

# Sukhothai (Using the pre-trimmed temp_short_ref.wav as the reference voice)
print("\n--- Generating voice for: Sukhothai ---")
pipeline(
    text="สวัสดีเน้อ ผมคือผู้ช่วยปัญญาประดิษฐ์ประจำเว็บหนังสือชุดฟิสิกส์พื้นฐาน ตอนนี้มีหนังสือครบ 6 เล่มแล้วเน้อ ทั้งภาษาไทย อังกฤษ และจีน ถามจิ่มได้เลยเนอว่าอยากรู้อะไรเกี่ยวกับหนังสือ เช่น แนะนำเล่มที่เหมาะกับสาขาวิชา วิธีดาวน์โหลด หรือวิธีอ่านออนไลน์เน้อ",
    ref_voice="ref_samples/temp_short_ref.wav",
    ref_text="สวัสดีครับ วันนี้ผมโคลนนิ่งเสียงภาษาไทยครับ ทดสอบระบบเสียงโคลนนิ่งภาษาไทย ยินดีที่ได้รู้จักทุกท่าน ในวิชาฟิสิกส์นั้น การคำนวณคือพื้นฐาน สิ่งที่สำคัญคือความเข้าใจในธรรมชาติของวิชาฟิสิกส์",
    output_file="../assets/audio/landing_voice_guide_sukhothai.wav"
)
print("Saved landing_voice_guide_sukhothai.wav")

print("\nAll tasks completed!")
