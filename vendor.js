const translations = {
    en: {
        title: "Welcome! Bride and Groom",
        home: "Home",
        vendor: "Vendor",
        chat: "Chat",
        budget_calculator: "Budget Calculator",
        about: "About",
        vendor_title: "Choose the Best Vendor <span>for Your Wedding</span>",
        vendor_description: "There is one proverb said that “In the arithmetic of love, one plus one equals everything, and two minus one equals nothing.” —Mignon McLaughlin So choose the right vendor for your wedding, for your very special day.",
        footer_bride_groom: "BRIDE & GROOM",
        footer_about: "About Bride & Groom",
        footer_contact: "Contact Us",
        footer_help: "Helpdesk",
        footer_privacy: "Privacy & Policy",
        footer_language: "Language"
    },
    id: {
        title: "Selamat Datang! Mempelai Pria dan Wanita",
        home: "Beranda",
        vendor: "Vendor",
        chat: "Chat",
        budget_calculator: "Kalkulator Anggaran",
        about: "Tentang",
        vendor_title: "Pilih Vendor Terbaik <span>untuk Pernikahan Anda</span>",
        vendor_description: "Ada pepatah yang mengatakan bahwa “Dalam aritmatika cinta, satu tambah satu sama dengan segalanya, dan dua minus satu sama dengan tidak ada.” —Mignon McLaughlin Jadi pilihlah vendor yang tepat untuk pernikahan Anda, untuk hari istimewa Anda.",
        footer_bride_groom: "MEMPELAI PRIA & WANITA",
        footer_about: "Tentang Mempelai Pria & Wanita",
        footer_contact: "Hubungi Kami",
        footer_help: "Pusat Bantuan",
        footer_privacy: "Privasi & Kebijakan",
        footer_language: "Bahasa"
    },
    zh: {
        title: "欢迎！新郎和新娘",
        home: "首页",
        vendor: "供应商",
        chat: "聊天",
        budget_calculator: "预算计算器",
        about: "关于",
        vendor_title: "选择最好的供应商 <span>为您的婚礼</span>",
        vendor_description: "有句谚语说：“在爱情的算术中，一加一等于一切，二减一等于无。” —Mignon McLaughlin 所以选择合适的供应商为您的婚礼，为您非常特别的日子。",
        footer_bride_groom: "新郎 & 新娘",
        footer_about: "关于新郎 & 新娘",
        footer_contact: "联系我们",
        footer_help: "帮助台",
        footer_privacy: "隐私政策",
        footer_language: "语言"
    },
    ja: {
        title: "ようこそ！新郎新婦",
        home: "ホーム",
        vendor: "ベンダー",
        chat: "チャット",
        budget_calculator: "予算計算機",
        about: "約",
        vendor_title: "最高のベンダーを選ぶ <span>あなたの結婚式のために</span>",
        vendor_description: "ある諺にこう言われています：「愛の算数では、1たす1はすべてを意味し、2ひく1は何も意味しない。」 —ミニョン・マクラフリン だからあなたの結婚式のために、あなたの非常に特別な日のために、正しいベンダーを選んでください。",
        footer_bride_groom: "新郎 & 新婦",
        footer_about: "新郎 & 新婦について",
        footer_contact: "お問い合わせ",
        footer_help: "ヘルプデスク",
        footer_privacy: "プライバシー & ポリシー",
        footer_language: "言語"
    },
    ar: {
        title: "أهلاً وسهلاً! العريس والعروس",
        home: "الصفحة الرئيسية",
        vendor: "بائع",
        chat: "دردشة",
        budget_calculator: "حاسبة الميزانية",
        about: "حول",
        vendor_title: "اختر أفضل بائع <span>لحفل زفافك</span>",
        vendor_description: "هناك قول مأثور يقول: \"في حساب الحب، واحد زائد واحد يساوي كل شيء، واثنين ناقص واحد يساوي لا شيء.\" —مينيون ماكلوغلين لذا اختر البائع المناسب لحفل زفافك، ليومك المميز جدًا.",
        footer_bride_groom: "العريس والعروس",
        footer_about: "حول العريس والعروس",
        footer_contact: "اتصل بنا",
        footer_help: "مكتب المساعدة",
        footer_privacy: "الخصوصية والسياسة",
        footer_language: "لغة"
    }
};

function changeLanguage() {
    const selectedLanguage = document.getElementById('language-select').value;
    const elements = document.querySelectorAll('[data-i18n]');

    elements.forEach((element) => {
        const translationKey = element.getAttribute('data-i18n');
        if (translations[selectedLanguage][translationKey]) {
            element.innerHTML = translations[selectedLanguage][translationKey];
        }
    });
}

// Set default language based on HTML lang attribute or default to 'en'
document.addEventListener('DOMContentLoaded', () => {
    const defaultLanguage = document.documentElement.lang || 'en';
    document.getElementById('language-select').value = defaultLanguage;
    changeLanguage();
});
