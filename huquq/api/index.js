// ===============================================================
// api/index.js
// Bu fayl Vercel yoki boshqa Node.js platformasida ishlaydi.
// U foydalanuvchidan savolni oladi, uni Gemini API ga yuboradi 
// va javobni qaytaradi.
// ===============================================================

// Vercelning AI kutubxonasidan foydalanishimiz shart emas, lekin
// u standart muhitni yaratishga yordam beradi. Shunga qaramay,
// bu yerda uni to'liq emas, faqat standart `fetch` ishlatamiz.
// Bu yanada sodda va qulay.

// Vercel uchun zarur konfiguratsiya - bu funktsiyani Edge da ishlatishni aytadi
// Edge-da funktsiyalar juda tezkor ishlaydi
export const config = {
  runtime: 'edge',
};

// Asosiy handler funktsiyasi - har bir so'rov kelganda bu ishlaydi
export default async function handler(req) {
  // Faqat POST so'rovlarini qabul qilamiz
  if (req.method !== 'POST') {
    return new Response(JSON.stringify({ error: 'Faqat POST so\'rovlari ruxsat etilgan.' }), {
      status: 405, // Method Not Allowed
      headers: { 'Content-Type': 'application/json' },
    });
  }

  try {
    // So'rov tanasidan (body) JSON formatida savolni olamiz
    const { question } = await req.json();

    // Agar savol bo'lmasa, xatolik qaytaramiz
    if (!question || question.trim() === '') {
      return new Response(JSON.stringify({ error: 'Savol kiritilmagan.' }), {
        status: 400, // Bad Request
        headers: { 'Content-Type': 'application/json' },
      });
    }

    // Gemini API kalitini Atrof-muhit o'zgaruvchisidan olamiz
    // Bu kalitni Vercel saytida kirityapmiz (qadam 4)
    const apiKey = process.env.GEMINI_API_KEY;

    // Agar kalit o'rnatilmagan bo'lsa, darhol xatolik
    if (!apiKey) {
      console.error('GEMINI_API_KEY atrof-muhit o\'zgaruvchisi topilmadi.');
      return new Response(JSON.stringify({ error: 'Server konfiguratsiyasi xato. Admin bilan bog\'laning.' }), {
        status: 500,
        headers: { 'Content-Type': 'application/json' },
      });
    }

    // AI ga beriladigan asosiy ko'rsatma
    const system_prompt = `Sen O'zbekiston Respublikasi qonunlari bo'yicha chuqur bilimga ega bo'lgan shaxsiy yuridik maslahatchisandes. Foydalanuvchining savollariga faqat O'zbekiston qonunlariga asoslanib, aniq, qisqa va o'zbek tilida tushunarli javob ber. Agar savolga javob qonunda aniq belgilanmagan bo'lsa, 'Ushbu masala bo'yicha aniq ma'lumot topilmadi, professional huquqshunoslardan maslahat oling' deb javob ber.`;

    // Gemini API ga yuboriladigan ma'lumotlar
    const geminiPayload = {
      contents: [{
        parts: [{
          text: `${system_prompt}\n\nFoydalanuvchi savoli: ${question}`
        }]
      }]
    };

    // Gemini API ga so'rov yuboramiz
    const geminiResponse = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=${apiKey}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(geminiPayload),
    });

    // API javobni tekshiramiz
    if (!geminiResponse.ok) {
      const errorData = await geminiResponse.text();
      console.error('Gemini API Error:', errorData);
      throw new Error(`Gemini API bilan muammo: Status ${geminiResponse.status}`);
    }

    // API dan javobni olib, JSON ga aylantiramiz
    const result = await geminiResponse.json();

    // Gemini javobidan to'g'ri matnni ajratib olamiz
    const ai_answer = result.candidates[0]?.content?.parts[0]?.text || 'Javob olinmadi. Iltimos, savolni qayta yozing.';

    // Muvaffaqiyatli javobni qaytaramiz
    return new Response(JSON.stringify({ answer: ai_answer }), {
      status: 200, // OK
      headers: { 'Content-Type': 'application/json' },
    });

  } catch (error) {
    // Agar yuqorida qandaydir xatolik yuz bersa, uni ushlaymiz
    console.error('Serverda umumiy xatolik:', error);
    return new Response(JSON.stringify({ error: 'Serverda ichki xatolik yuz berdi. Iltimos, keyinroq harakat qiling.' }), {
      status: 500, // Internal Server Error
      headers: { 'Content-Type': 'application/json' },
    });
  }
}
