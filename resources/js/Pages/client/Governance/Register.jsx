import React, { useEffect, useState } from "react";
import { Head, useForm } from "@inertiajs/react";
import Swal from "sweetalert2";

const instances = [
    "Chambre des Sages",
    "Advisory Board",
    "Comité thématique continental",
    "Comité scientifique de l'IAPS",
    "Comité de pilotage – Grande Réparation de la Conscience",
    "Autre / sur invitation",
];

const pillars = [
    {
        id: "P1",
        title: "P1-Capital humain & travail",
        options: [
            "Jeunesse & compétences",
            "NEET/Néo-NEET",
            "Employabilité",
            "Entrepreneuriat",
            "Économie majoritaire (informelle)",
        ],
    },
    {
        id: "P2",
        title: "P2-Genre, inclusion & diverse abilities",
        options: [
            "Autonomisation économique des femmes",
            "Inclusion du handicap",
            "Travailleurs vulnérables/invisibles",
            "Justice intergénérationnelle",
        ],
    },
    {
        id: "P3",
        title: "P3-Santé, protection sociale & démographie",
        options: [
            "Santé publique",
            "Protection sociale",
            "Vieillissement & fécondité",
            "Bien-être",
        ],
    },
    {
        id: "P4",
        title: "P4-Mobilité, migration & diaspora",
        options: [
            "Migrations intra-africaines",
            "Diaspora & talents",
            "Urbanisation",
            "Mobilités climatiques",
        ],
    },
    {
        id: "P5",
        title: "P5-Gouvernance, démocratie & contrat social",
        options: [
            "Confiance institutionnelle",
            "Participation & redevabilité",
            "Dialogue État-citoyens",
            "Engagement civique & volontariat",
        ],
    },
];

const transversalForces = [
    "IA, tech & souveraineté numérique",
    "Climat, durabilité & justice environnementale",
    "Territoires, légitimité & mise en œuvre",
];

const committees = [...pillars.map((p) => p.title), ...transversalForces];

const skillsOptions = [
    "Statistique & économétrie",
    "Science des données",
    "Conception d'indices/indicateurs",
    "Évaluation d'impact",
    "Prospective",
    "Recherche qualitative/anthropologie",
    "Philosophie, histoire & pensée africaine",
    "Droit & politiques publiques",
    "Plaidoyer & communication",
    "Formation & ingénierie pédagogique",
    "Autre",
];

const sectorsOptions = [
    "Recherche/université",
    "Administration publique",
    "Organisation internationale ou africaine",
    "Société civile",
    "Secteur privé",
    "Philanthropie",
    "Médias",
    "Autre",
];

const languages = [
    { value: "fr", label: "Français" },
    { value: "en", label: "English" },
    { value: "ar", label: "العربية" },
    { value: "pt", label: "Português" },
    { value: "sw", label: "Swahili" },
    { value: "es", label: "Español" },
    { value: "zgh", label: "ⵜⴰⵎⴰⵣⵉⵖⵜ / الأمازيغية" },
    { value: "other", label: "Autre / Other" },
];

const regions = ["Nord", "Ouest", "Centre", "Est", "Australe", "Diaspora"];

const initialData = {
    governance_instance: "",
    thematic_committee: "",

    full_name: "",
    email: "",
    phone: "",
    country: "",
    african_region: "",

    organization: "",
    current_position: "",
    professional_title: "",
    personal_capacity: false,

    expertise: [],
    expertise_other: "",

    skills: [],
    skills_other: "",

    sectors: [],
    sectors_other: "",

    biography_fr: "",
    biography_long: "",

    linkedin_url: "",
    publications_url: "",

    photo: null,

    working_languages: ["fr"],
    working_language_other: "",
    preferred_language: "fr",
    preferred_language_other: "",

    charter_accepted: false,
    no_conflict_of_interest: false,
    has_disability: false,
    accessibility_needs: "",

    data_processing_consent: false,
    publication_consent: false,
    communications_consent: false,
};

const inputClass =
    "w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-[#174f4b] focus:ring-4 focus:ring-[#174f4b]/10";

const sections = [
    { number: "01", title: "Instance visée", subtitle: "Target governance body / الهيئة المستهدفة" },
    { number: "02", title: "Identité", subtitle: "Identity / الهوية" },
    { number: "03", title: "Profil professionnel", subtitle: "Professional profile / الملف المهني" },
    { number: "04", title: "Expertise : thématiques", subtitle: "Thematic expertise / الخبرات الموضوعية" },
    { number: "05", title: "Expertise : compétences", subtitle: "Skills and competencies / المهارات والكفاءات" },
    { number: "06", title: "Secteur d'exercice", subtitle: "Sector of activity / قطاع العمل" },
    { number: "07", title: "Biographie & liens", subtitle: "Biography and links / السيرة الذاتية والروابط" },
    { number: "08", title: "Photo professionnelle", subtitle: "Professional photograph / الصورة المهنية" },
    { number: "09", title: "Langues", subtitle: "Languages / اللغات" },
    { number: "10", title: "Engagement & accessibilité", subtitle: "Commitment and accessibility / الالتزام وإمكانية الوصول" },
    { number: "11", title: "Consentements", subtitle: "Consents / الموافقات" },
    { number: "12", title: "Information CNDP", subtitle: "Data protection information / معلومات حماية البيانات" },
];

function Section({ number, title, subtitle, children }) {
    return (
        <section className="grid gap-6 border-t border-[#174f4b]/15 px-5 py-9 first:border-t-0 sm:px-8 lg:grid-cols-[220px_minmax(0,1fr)] lg:gap-10 lg:px-10 lg:py-12">
            <div className="self-start lg:sticky lg:top-8">
                <span className="text-sm font-bold text-[#a8743d]">{number}</span>
                <h2 className="mt-1 text-xl font-bold leading-snug text-[#174f4b]">{title}</h2>
                <p className="mt-2 text-xs leading-5 text-gray-500">{subtitle}</p>
            </div>
            <div className="min-w-0 space-y-6">{children}</div>
        </section>
    );
}

function Field({ label, required, error, children, hint }) {
    return (
        <div>
            {label && (
                <label className="mb-2 block text-sm font-semibold text-gray-800">
                    {label}
                    {required && <span className="ml-1 text-red-500">*</span>}
                </label>
            )}
            {hint && <p className="mb-2 text-xs text-gray-500">{hint}</p>}
            {children}
            {error && <p className="mt-2 text-sm text-red-600">⚠ {error}</p>}
        </div>
    );
}

function CheckboxCard({ checked, onChange, children }) {
    return (
        <label
            className={`flex cursor-pointer items-start gap-3 rounded-xl border p-3 transition ${
                checked
                    ? "border-[#174f4b] bg-[#174f4b]/5"
                    : "border-gray-200 hover:border-[#174f4b]/50 hover:bg-gray-50"
            }`}
        >
            <input
                type="checkbox"
                checked={checked}
                onChange={onChange}
                className="mt-1 h-4 w-4 shrink-0 rounded border-gray-300 text-[#174f4b] focus:ring-[#174f4b]"
            />
            <span className="text-sm leading-relaxed text-gray-700">{children}</span>
        </label>
    );
}

function RadioCard({ checked, onChange, children, name }) {
    return (
        <label
            className={`flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition ${
                checked
                    ? "border-[#174f4b] bg-[#174f4b]/5"
                    : "border-gray-200 hover:border-[#174f4b]/50"
            }`}
        >
            <input
                type="radio"
                name={name}
                checked={checked}
                onChange={onChange}
                className="mt-1 h-4 w-4 shrink-0 accent-[#174f4b]"
            />
            <span className="text-sm font-medium text-gray-700">{children}</span>
        </label>
    );
}

// Champ affiché quand « Autre » est sélectionné
function OtherInput({ label, value, onChange, error, maxLength = 255 }) {
    return (
        <Field label={label} required error={error}>
            <input
                className={inputClass}
                value={value}
                onChange={(e) => onChange(e.target.value)}
                maxLength={maxLength}
            />
        </Field>
    );
}

function ErrorList({ errors }) {
    const messages = Object.values(errors);

    if (!messages.length) return null;

    return (
        <div className="rounded-xl border border-red-200 bg-red-50 p-5">
            <h3 className="mb-2 font-bold text-red-700">
                Please correct the following errors / Veuillez corriger :
            </h3>
            <ul className="list-inside list-disc space-y-1 text-sm text-red-600">
                {messages.map((message, index) => (
                    <li key={index}>{message}</li>
                ))}
            </ul>
        </div>
    );
}

export default function Register() {
    const { data, setData, post, processing, errors, progress, reset } =
        useForm(initialData);

    const [preview, setPreview] = useState(null);
    const [photoError, setPhotoError] = useState("");
    const [fileKey, setFileKey] = useState(0);

    const [countries, setCountries] = useState([]);
    const [countriesLoading, setCountriesLoading] = useState(true);

    const [countrySearch, setCountrySearch] = useState("");
    const [showCountries, setShowCountries] = useState(false);
    const [countriesError, setCountriesError] = useState("");

    const filteredCountries = countries.filter((country) =>
        country.name.toLowerCase().includes(countrySearch.toLowerCase())
    );

useEffect(() => {
    const controller = new AbortController();

    const loadCountries = async () => {
        // false = URL relative (/api/countries), donc même domaine que la page
        const url = route("api.countries", undefined, false);

        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            setCountries(result.countries || []);
            setCountriesError("");
        } catch (error) {
            if (error.name === "AbortError") return;

            console.error("Countries loading error:", url, error);
            setCountriesError("Impossible de charger la liste des pays. Rechargez la page.");
        } finally {
            if (!controller.signal.aborted) {
                setCountriesLoading(false);
            }
        }
    };

    loadCountries();

    return () => controller.abort();
}, []);

    const isThematic =
        data.governance_instance === "Comité thématique continental";

    useEffect(() => {
        if (!data.photo) {
            setPreview(null);
            return;
        }

        const url = URL.createObjectURL(data.photo);
        setPreview(url);

        return () => URL.revokeObjectURL(url);
    }, [data.photo]);

    useEffect(() => {
        if (Object.keys(errors).length) {
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    }, [errors]);

    const toggleArray = (field, value) => {
        const current = data[field] || [];

        setData(
            field,
            current.includes(value)
                ? current.filter((item) => item !== value)
                : [...current, value]
        );
    };

    const handlePhoto = (file) => {
        setPhotoError("");

        if (!file) {
            setData("photo", null);
            return;
        }

        const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

        if (!allowedTypes.includes(file.type)) {
            setPhotoError("Format invalide. JPG, PNG ou WEBP uniquement.");
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            setPhotoError("La photo ne doit pas dépasser 10 Mo.");
            return;
        }

        const image = new Image();
        const objectUrl = URL.createObjectURL(file);

        image.onload = () => {
            if (image.width < 800 || image.height < 800) {
                setPhotoError("La photo doit mesurer au minimum 800 × 800 pixels.");
                setData("photo", null);
            } else if (Math.abs(image.width - image.height) > 2) {
                setPhotoError("Veuillez choisir une photo carrée.");
                setData("photo", null);
            } else {
                setData("photo", file);
            }

            URL.revokeObjectURL(objectUrl);
        };

        image.onerror = () => {
            setPhotoError("Impossible de lire cette image.");
            URL.revokeObjectURL(objectUrl);
        };

        image.src = objectUrl;
    };

    const submit = (e) => {
        e.preventDefault();

        if (!data.photo) {
            setPhotoError("La photo professionnelle est obligatoire.");
            window.scrollTo({ top: 0, behavior: "smooth" });
            return;
        }

        post(route("governance.store"), {
            forceFormData: true,
            preserveScroll: true,

            onSuccess: (page) => {
                const flash = page.props.flash || {};

                if (flash.success) {
                    Swal.fire({
                        icon: flash.error ? "warning" : "success",
                        title: "Registration saved / Inscription enregistrée",
                        text: flash.error || flash.success,
                        confirmButtonColor: "#174f4b",
                    });

                    reset();
                    setCountrySearch("");
                    setPreview(null);
                    setPhotoError("");
                    setFileKey((key) => key + 1);
                } else if (flash.error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error / Erreur",
                        text: flash.error,
                        confirmButtonColor: "#174f4b",
                    });
                }
            },

            onError: () => {
                window.scrollTo({ top: 0, behavior: "smooth" });
            },
        });
    };

    return (
        <>
            <Head title="Governance Registration | The Social Observatory" />

            <main className="min-h-screen bg-[#f7f8f6] pb-16">
                {/* Header */}
                <div className="mx-auto w-full max-w-7xl px-3 pt-3 sm:px-6 sm:pt-6">
                    <img
                        src="/ww.jpeg"
                        alt="The Social Observatory"
                        className="block h-auto w-full rounded-2xl sm:rounded-3xl"
                    />
                </div>

                <header className="mx-auto max-w-3xl px-4 py-10 text-center sm:py-14">
                    <p className="font-semibold text-[#a8743d]">The Social Observatory</p>
                    <h1 className="mt-3 text-3xl font-bold leading-tight text-[#174f4b] sm:text-5xl">
                        Governance Registration
                    </h1>
                    <h2 className="mt-3 text-xl text-gray-700">
                        Inscription aux instances de gouvernance
                    </h2>
                    <p className="mt-2 text-xl text-gray-700" dir="rtl" lang="ar">
                        التسجيل في هيئات الحوكمة
                    </p>
                    <div className="mx-auto mt-8 max-w-xl space-y-1 border-t border-[#174f4b]/15 pt-6 text-sm leading-7 text-gray-600">
                        <p>Les champs marqués d'un astérisque (*) sont obligatoires.</p>
                        <p>Fields marked with (*) are mandatory.</p>
                        <p dir="rtl" lang="ar">الحقول المشار إليها بعلامة (*) إجبارية.</p>
                    </div>
                </header>

                <div className="mx-auto max-w-5xl space-y-6 px-4">
                    {/* Intro */}
                    <div className="rounded-2xl border border-[#ecd3b3] bg-white p-5 shadow-sm sm:p-7">
                        <h2 className="font-bold text-[#174f4b]">
                            Instructions / Instructions / التعليمات
                        </h2>
                        <p className="mt-3 text-sm leading-7 text-gray-600">
                            Veuillez renseigner les informations demandées avec précision. Les champs
                            marqués d'un astérisque (*) sont obligatoires.
                        </p>
                        <p className="mt-2 text-sm leading-7 text-gray-600">
                            Please provide accurate information. Fields marked with (*) are mandatory.
                        </p>
                        <p className="mt-2 text-sm leading-7 text-gray-600" dir="rtl">
                            يرجى إدخال المعلومات المطلوبة بدقة. الحقول المشار إليها بعلامة (*) إجبارية.
                        </p>
                    </div>

                    <ErrorList errors={errors} />

                    <form onSubmit={submit} className="rounded-2xl border border-[#174f4b]/15 bg-white">
                        {/* 1. Instance */}
                        <Section {...sections[0]}>
                            <Field
                                label="Instance de gouvernance / Governance body / الهيئة"
                                required
                                error={errors.governance_instance}
                            >
                                <div className="grid gap-3 sm:grid-cols-2">
                                    {instances.map((item) => (
                                        <RadioCard
                                            key={item}
                                            name="governance_instance"
                                            checked={data.governance_instance === item}
                                            onChange={() =>
                                                setData((prev) => ({
                                                    ...prev,
                                                    governance_instance: item,
                                                    thematic_committee: "",
                                                }))
                                            }
                                        >
                                            {item}
                                        </RadioCard>
                                    ))}
                                </div>
                            </Field>

                            {isThematic && (
                                <Field
                                    label="Choix du comité / Committee selection / اختيار اللجنة"
                                    required
                                    error={errors.thematic_committee}
                                >
                                    <div className="grid gap-3">
                                        {committees.map((committee) => (
                                            <RadioCard
                                                key={committee}
                                                name="thematic_committee"
                                                checked={data.thematic_committee === committee}
                                                onChange={() => setData("thematic_committee", committee)}
                                            >
                                                {committee}
                                            </RadioCard>
                                        ))}
                                    </div>
                                </Field>
                            )}
                        </Section>

                        {/* 2. Identity */}
                        <Section {...sections[1]}>
                            <div className="grid gap-5 sm:grid-cols-2">
                                <Field label="Nom complet / Full name / الاسم الكامل" required error={errors.full_name}>
                                    <input
                                        className={inputClass}
                                        value={data.full_name}
                                        onChange={(e) => setData("full_name", e.target.value)}
                                        autoComplete="name"
                                    />
                                </Field>

                                <Field label="Email / البريد الإلكتروني" required error={errors.email}>
                                    <input
                                        type="email"
                                        className={inputClass}
                                        value={data.email}
                                        onChange={(e) => setData("email", e.target.value)}
                                        autoComplete="email"
                                    />
                                </Field>

                                <Field label="Téléphone / WhatsApp / الهاتف" error={errors.phone}>
                                    <input
                                        type="tel"
                                        className={inputClass}
                                        value={data.phone}
                                        onChange={(e) => setData("phone", e.target.value)}
                                        placeholder="+212..."
                                    />
                                </Field>

                                <Field label="Pays / Country / الدولة" required  error={errors.country || countriesError}>
                                    <div className="relative">
                                        <input
                                            type="text"
                                            value={countrySearch}
                                            onChange={(e) => {
                                                setCountrySearch(e.target.value);
                                                setData("country", "");
                                                setShowCountries(true);
                                            }}
                                            onFocus={() => setShowCountries(true)}
                                            onBlur={() => setTimeout(() => setShowCountries(false), 150)}
                                            placeholder={
                                                countriesLoading
                                                    ? "Chargement des pays..."
                                                    : "Rechercher un pays..."
                                            }
                                            autoComplete="off"
                                            className={inputClass}
                                            required
                                        />

                                        {showCountries && !countriesLoading && (
                                            <div className="absolute z-50 mt-2 max-h-60 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl">
                                                {filteredCountries.length > 0 ? (
                                                    filteredCountries.map((country, index) => (
                                                        <button
                                                            key={country.code || index}
                                                            type="button"
                                                            onMouseDown={(e) => e.preventDefault()}
                                                            onClick={() => {
                                                                setData("country", country.name);
                                                                setCountrySearch(country.name);
                                                                setShowCountries(false);
                                                            }}
                                                            className="w-full px-4 py-3 text-left text-sm text-gray-700 transition hover:bg-[#174f4b]/10 hover:text-[#174f4b]"
                                                        >
                                                            {country.name}
                                                        </button>
                                                    ))
                                                ) : (
                                                    <p className="px-4 py-3 text-sm text-gray-500">
                                                        Aucun pays trouvé.
                                                    </p>
                                                )}
                                            </div>
                                        )}
                                    </div>
                                </Field>
                            </div>

                            <Field
                                label="Région africaine de rattachement / African region / المنطقة الإفريقية"
                                required
                                error={errors.african_region}
                            >
                                <div className="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    {regions.map((region) => (
                                        <RadioCard
                                            key={region}
                                            name="african_region"
                                            checked={data.african_region === region}
                                            onChange={() => setData("african_region", region)}
                                        >
                                            {region}
                                        </RadioCard>
                                    ))}
                                </div>
                            </Field>
                        </Section>

                        {/* 3. Professional */}
                        <Section {...sections[2]}>
                            <div className="grid gap-5 sm:grid-cols-2">
                                <Field
                                    label="Organisation actuelle / Current organization / المؤسسة الحالية"
                                    required
                                    error={errors.organization}
                                >
                                    <input
                                        className={inputClass}
                                        value={data.organization}
                                        onChange={(e) => setData("organization", e.target.value)}
                                    />
                                </Field>

                                <Field
                                    label="Fonction actuelle / Current position / الوظيفة الحالية"
                                    required
                                    error={errors.current_position}
                                >
                                    <input
                                        className={inputClass}
                                        value={data.current_position}
                                        onChange={(e) => setData("current_position", e.target.value)}
                                    />
                                </Field>

                                <Field
                                    label="Titre pour le visuel / Title for presentation / المسمى للعرض"
                                    required
                                    error={errors.professional_title}
                                >
                                    <input
                                        className={inputClass}
                                        value={data.professional_title}
                                        onChange={(e) => setData("professional_title", e.target.value)}
                                        placeholder="Professeur, Chercheur, Expert..."
                                    />
                                </Field>
                            </div>

                            <Field error={errors.personal_capacity}>
                                <CheckboxCard
                                    checked={data.personal_capacity}
                                    onChange={(e) => setData("personal_capacity", e.target.checked)}
                                >
                                    Je m'engage à titre personnel, sans engager mon institution.
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I commit in my personal capacity, without binding my institution.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        ألتزم بصفتي الشخصية دون إلزام مؤسستي.
                                    </span>
                                    <span className="mt-1 block text-xs font-semibold text-red-500">
                                        Required / Obligatoire / إجباري
                                    </span>
                                </CheckboxCard>
                            </Field>
                        </Section>

                        {/* 4. Thematic expertise */}
                        <Section {...sections[3]}>
                            <Field
                                label="Sélectionnez vos domaines d'expertise / Select your areas of expertise / اختر مجالات خبرتك"
                                required
                                error={errors.expertise}
                                hint="Plusieurs choix possibles / Multiple selections allowed / يمكن اختيار عدة خيارات"
                            >
                                {pillars.map((pillar) => (
                                    <div key={pillar.id} className="mb-5 rounded-xl border border-gray-200 p-4">
                                        <h3 className="mb-4 font-bold text-[#174f4b]">{pillar.title}</h3>
                                        <div className="grid gap-3 sm:grid-cols-2">
                                            {pillar.options.map((option) => (
                                                <CheckboxCard
                                                    key={option}
                                                    checked={data.expertise.includes(option)}
                                                    onChange={() => toggleArray("expertise", option)}
                                                >
                                                    {option}
                                                </CheckboxCard>
                                            ))}
                                        </div>
                                    </div>
                                ))}

                                <div className="rounded-xl border border-[#ecd3b3] bg-[#fdf8f1] p-4">
                                    <h3 className="mb-4 font-bold text-[#174f4b]">
                                        Forces transversales / Cross-cutting forces / القوى العرضية
                                    </h3>
                                    <div className="grid gap-3">
                                        {transversalForces.map((option) => (
                                            <CheckboxCard
                                                key={option}
                                                checked={data.expertise.includes(option)}
                                                onChange={() => toggleArray("expertise", option)}
                                            >
                                                {option}
                                            </CheckboxCard>
                                        ))}
                                    </div>
                                </div>

                                <div className="mt-4">
                                    <CheckboxCard
                                        checked={data.expertise.includes("Autre")}
                                        onChange={() => toggleArray("expertise", "Autre")}
                                    >
                                        Autre / Other / أخرى
                                    </CheckboxCard>
                                </div>
                            </Field>

                            {data.expertise.includes("Autre") && (
                                <OtherInput
                                    label="Précisez votre domaine / Specify / حدد مجال الخبرة"
                                    value={data.expertise_other}
                                    onChange={(value) => setData("expertise_other", value)}
                                    error={errors.expertise_other}
                                />
                            )}
                        </Section>

                        {/* 5. Skills */}
                        <Section {...sections[4]}>
                            <Field
                                label="Compétences / Skills / المهارات"
                                required
                                error={errors.skills}
                                hint="Plusieurs choix possibles / Multiple selections allowed"
                            >
                                <div className="grid gap-3 sm:grid-cols-2">
                                    {skillsOptions.map((skill) => (
                                        <CheckboxCard
                                            key={skill}
                                            checked={data.skills.includes(skill)}
                                            onChange={() => toggleArray("skills", skill)}
                                        >
                                            {skill}
                                        </CheckboxCard>
                                    ))}
                                </div>
                            </Field>

                            {data.skills.includes("Autre") && (
                                <OtherInput
                                    label="Précisez vos autres compétences / Specify other skills / حدد مهارات أخرى"
                                    value={data.skills_other}
                                    onChange={(value) => setData("skills_other", value)}
                                    error={errors.skills_other}
                                />
                            )}
                        </Section>

                        {/* 6. Sector */}
                        <Section {...sections[5]}>
                            <Field
                                label="Secteur d'exercice / Sector of activity / قطاع العمل"
                                required
                                error={errors.sectors}
                                hint="Plusieurs choix possibles / Multiple selections allowed"
                            >
                                <div className="grid gap-3 sm:grid-cols-2">
                                    {sectorsOptions.map((sector) => (
                                        <CheckboxCard
                                            key={sector}
                                            checked={data.sectors.includes(sector)}
                                            onChange={() => toggleArray("sectors", sector)}
                                        >
                                            {sector}
                                        </CheckboxCard>
                                    ))}
                                </div>
                            </Field>

                            {data.sectors.includes("Autre") && (
                                <OtherInput
                                    label="Précisez le secteur / Specify the sector / حدد القطاع"
                                    value={data.sectors_other}
                                    onChange={(value) => setData("sectors_other", value)}
                                    error={errors.sectors_other}
                                />
                            )}
                        </Section>

                        {/* 7. Biography */}
                        <Section {...sections[6]}>
                            <Field
                                label="Bio courte FR / Short biography FR / السيرة الفرنسية"
                                required
                                error={errors.biography_fr}
                                hint="Maximum 600 caractères / Maximum 600 characters"
                            >
                                <textarea
                                    rows={5}
                                    maxLength={600}
                                    className={inputClass}
                                    value={data.biography_fr}
                                    onChange={(e) => setData("biography_fr", e.target.value)}
                                />
                                <p className="mt-1 text-right text-xs text-gray-400">
                                    {data.biography_fr.length}/600
                                </p>
                            </Field>

                            <Field
                                label="Bio longue / Long biography / السيرة المطولة"
                                error={errors.biography_long}
                                hint="Facultatif / Optional - Maximum 3000 characters"
                            >
                                <textarea
                                    rows={6}
                                    maxLength={3000}
                                    className={inputClass}
                                    value={data.biography_long}
                                    onChange={(e) => setData("biography_long", e.target.value)}
                                />
                                <p className="mt-1 text-right text-xs text-gray-400">
                                    {data.biography_long.length}/3000
                                </p>
                            </Field>

                            <div className="grid gap-5 sm:grid-cols-2">
                                <Field label="LinkedIn / رابط LinkedIn" required error={errors.linkedin_url}>
                                    <input
                                        type="url"
                                        className={inputClass}
                                        placeholder="https://www.linkedin.com/in/..."
                                        value={data.linkedin_url}
                                        onChange={(e) => setData("linkedin_url", e.target.value)}
                                    />
                                </Field>

                                <Field
                                    label="Publications / Site web / المنشورات أو الموقع"
                                    error={errors.publications_url}
                                >
                                    <input
                                        type="url"
                                        className={inputClass}
                                        placeholder="https://..."
                                        value={data.publications_url}
                                        onChange={(e) => setData("publications_url", e.target.value)}
                                    />
                                </Field>
                            </div>
                        </Section>

                        {/* 8. Photo */}
                        <Section {...sections[7]}>
                            <Field
                                label="Photo professionnelle / Professional photo / الصورة المهنية"
                                required
                                error={errors.photo || photoError}
                                hint="Carrée, fond neutre, minimum 800 × 800 px. JPG / PNG / WEBP. Maximum 10 Mo."
                            >
                                <div className="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                                    {preview ? (
                                        <img
                                            src={preview}
                                            alt="Photo preview"
                                            className="mx-auto mb-4 h-36 w-36 rounded-xl object-cover shadow-md"
                                        />
                                    ) : (
                                        <div className="mx-auto mb-4 flex h-28 w-28 items-center justify-center rounded-full bg-[#174f4b]/10">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="48"
                                                height="48"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                            >
                                                <path d="M18 21a6 6 0 0 0-12 0" />
                                                <circle cx="12" cy="11" r="4" />
                                                <rect width="18" height="18" x="3" y="3" rx="2" />
                                            </svg>
                                        </div>
                                    )}

                                    <input
                                        key={fileKey}
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        onChange={(e) => handlePhoto(e.target.files?.[0])}
                                        className="mx-auto block max-w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#174f4b] file:px-4 file:py-2 file:font-semibold file:text-white"
                                    />

                                    {data.photo && (
                                        <p className="mt-3 text-sm text-green-700">{data.photo.name}</p>
                                    )}
                                </div>
                            </Field>
                        </Section>

                        {/* 9. Languages */}
                        <Section {...sections[8]}>
                            <Field
                                label="Langues de travail / Working languages / لغات العمل"
                                error={errors.working_languages}
                            >
                                <div className="grid gap-3 sm:grid-cols-2 md:grid-cols-3">
                                    {languages.map((lang) => (
                                        <CheckboxCard
                                            key={lang.value}
                                            checked={data.working_languages.includes(lang.value)}
                                            onChange={() => toggleArray("working_languages", lang.value)}
                                        >
                                            {lang.label}
                                        </CheckboxCard>
                                    ))}
                                </div>
                            </Field>

                            {data.working_languages.includes("other") && (
                                <OtherInput
                                    label="Précisez la langue / Specify the language / حدد اللغة"
                                    value={data.working_language_other}
                                    onChange={(value) => setData("working_language_other", value)}
                                    error={errors.working_language_other}
                                    maxLength={100}
                                />
                            )}

                            <Field
                                label="Langue de communication préférée / Preferred communication language / لغة التواصل المفضلة"
                                error={errors.preferred_language}
                            >
                                <div className="grid gap-3 sm:grid-cols-2 md:grid-cols-3">
                                    {languages.map((lang) => (
                                        <RadioCard
                                            key={lang.value}
                                            name="preferred_language"
                                            checked={data.preferred_language === lang.value}
                                            onChange={() => setData("preferred_language", lang.value)}
                                        >
                                            {lang.label}
                                        </RadioCard>
                                    ))}
                                </div>
                            </Field>

                            {data.preferred_language === "other" && (
                                <OtherInput
                                    label="Précisez la langue préférée / Specify / حدد لغة التواصل"
                                    value={data.preferred_language_other}
                                    onChange={(value) => setData("preferred_language_other", value)}
                                    error={errors.preferred_language_other}
                                    maxLength={100}
                                />
                            )}
                        </Section>

                        {/* 10. Engagement */}
                        <Section {...sections[9]}>
                            <Field error={errors.charter_accepted}>
                                <CheckboxCard
                                    checked={data.charter_accepted}
                                    onChange={(e) => setData("charter_accepted", e.target.checked)}
                                >
                                    J'adhère à la charte : bénévolat, indépendance et non-partisanerie. *
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I agree to the charter: volunteering, independence and non-partisanship.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        أوافق على الميثاق: العمل التطوعي والاستقلالية وعدم الحزبية.
                                    </span>
                                </CheckboxCard>
                            </Field>

                            <Field error={errors.no_conflict_of_interest}>
                                <CheckboxCard
                                    checked={data.no_conflict_of_interest}
                                    onChange={(e) => setData("no_conflict_of_interest", e.target.checked)}
                                >
                                    Je déclare n'avoir aucun conflit d'intérêts. *
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I declare that I have no conflict of interest.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        أصرّح بعدم وجود أي تضارب في المصالح.
                                    </span>
                                </CheckboxCard>
                            </Field>

                            <Field error={errors.has_disability}>
                                <CheckboxCard
                                    checked={data.has_disability}
                                    onChange={(e) => setData("has_disability", e.target.checked)}
                                >
                                    Oui, je suis en situation de handicap et j'ai des besoins d'accessibilité (facultatif)
                                    <span className="mt-1 block text-xs text-gray-500">
                                        Yes, I have a disability and accessibility needs (optional).
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        نعم، لدي إعاقة واحتياجات خاصة (اختياري).
                                    </span>
                                </CheckboxCard>
                            </Field>

                            {data.has_disability && (
                                <Field
                                    label="Type ou description du handicap / Type or description / نوع الإعاقة أو وصفها"
                                    error={errors.accessibility_needs}
                                >
                                    <textarea
                                        rows={3}
                                        maxLength={2000}
                                        className={inputClass}
                                        value={data.accessibility_needs}
                                        onChange={(e) => setData("accessibility_needs", e.target.value)}
                                    />
                                </Field>
                            )}
                        </Section>

                        {/* 11. Consents */}
                        <Section {...sections[10]}>
                            <Field error={errors.data_processing_consent}>
                                <CheckboxCard
                                    checked={data.data_processing_consent}
                                    onChange={(e) => setData("data_processing_consent", e.target.checked)}
                                >
                                    <strong>Traitement de mes données pour la gestion des instances *</strong>
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I consent to the processing of my data for governance management.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        أوافق على معالجة بياناتي لإدارة الهيئات.
                                    </span>
                                </CheckboxCard>
                            </Field>

                            <Field error={errors.publication_consent}>
                                <CheckboxCard
                                    checked={data.publication_consent}
                                    onChange={(e) => setData("publication_consent", e.target.checked)}
                                >
                                    <strong>Publication de mon profil et de ma photo sur le site et les supports</strong>
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I consent to publication of my profile and photo on the website and communication materials.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        أوافق على نشر ملفي الشخصي وصورتي على الموقع والمواد التعريفية.
                                    </span>
                                </CheckboxCard>
                            </Field>

                            <Field error={errors.communications_consent}>
                                <CheckboxCard
                                    checked={data.communications_consent}
                                    onChange={(e) => setData("communications_consent", e.target.checked)}
                                >
                                    <strong>Réception des communications de l'Observatoire Social</strong>
                                    <span className="mt-1 block text-xs text-gray-500">
                                        I agree to receive communications from the social Observatory.
                                    </span>
                                    <span className="mt-1 block text-xs text-gray-500" dir="rtl">
                                        أوافق على تلقي مراسلات المرصد الاجتماعي.
                                    </span>
                                </CheckboxCard>
                            </Field>

                            <p className="text-xs leading-6 text-gray-500">
                                * Le traitement des données est obligatoire. La publication et les
                                communications sont des consentements distincts et facultatifs.
                            </p>
                        </Section>

                        {/* 12. CNDP */}
                        <Section {...sections[11]}>
                            <div className="rounded-xl border border-[#ecd3b3] bg-[#fdf8f1] p-5 text-sm leading-7 text-gray-700">
                                <h3 className="mb-3 font-bold text-[#174f4b]">
                                    Information relative à la protection des données personnelles
                                </h3>
                                <p>
                                    Les données personnelles collectées dans ce formulaire sont destinées à
                                    la gestion des instances de gouvernance de The Social Observatory.
                                </p>
                                <p className="mt-3">
                                    Elles seront conservées pendant la durée nécessaire à cette finalité,
                                    conformément à la réglementation applicable en matière de protection des
                                    données personnelles, notamment la loi marocaine 09-08.
                                </p>
                                <p className="mt-3">
                                    Vous disposez des droits d'accès et de rectification de vos données,
                                    ainsi que des possibilités de retrait de vos consentements facultatifs,
                                    dans les conditions prévues par la réglementation.
                                </p>
                                <p className="mt-3">
                                    Pour toute demande, contactez :
                                    <a
                                        href="mailto:coordination@the-social-observatory.com"
                                        className="ml-1 font-semibold text-[#174f4b] underline"
                                    >
                                        coordination@the-social-observatory.com
                                    </a>
                                </p>

                                <hr className="my-4 border-[#ecd3b3]" />

                                <h3 className="mb-2 font-bold text-[#174f4b]">
                                    Personal data protection information
                                </h3>
                                <p>
                                    Your personal data will be used to manage the governance bodies of The
                                    Social Observatory and retained for the period necessary for this
                                    purpose, subject to applicable data protection requirements.
                                </p>
                                <p className="mt-3">
                                    You may exercise your rights of access and rectification and withdraw
                                    optional consents under the applicable conditions by contacting the
                                    coordination team.
                                </p>
                                <p className="mt-3" dir="rtl">
                                    تُستخدم بياناتك الشخصية لإدارة هيئات الحوكمة بالمرصد الاجتماعي، وتُحفظ
                                    للمدة اللازمة لهذا الغرض وفقاً للقانون المغربي 09-08. يمكنك طلب الوصول
                                    إلى بياناتك وتصحيحها وسحب موافقاتك الاختيارية وفقاً للشروط القانونية
                                    المعمول بها.
                                </p>
                            </div>
                        </Section>

                        {/* Upload progress */}
                        {progress && (
                            <div className="mx-5 mb-5 rounded-xl border border-gray-200 p-4 sm:mx-8">
                                <div className="mb-2 flex justify-between text-sm">
                                    <span className="font-medium text-[#174f4b]">Uploading...</span>
                                    <span>{progress.percentage}%</span>
                                </div>
                                <div className="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div
                                        className="h-full rounded-full bg-[#174f4b] transition-all"
                                        style={{ width: `${progress.percentage}%` }}
                                    />
                                </div>
                            </div>
                        )}

                        {/* Submit */}
                        <div className="rounded-b-2xl bg-[#174f4b] p-6 text-white sm:p-10">
                            <h2 className="text-xl font-bold">Final submission / Soumission finale</h2>
                            <p className="mt-2 text-sm leading-6 text-white/75">
                                Please review your information before submitting your registration.
                            </p>
                            <button
                                type="submit"
                                disabled={processing}
                                className="mt-6 flex w-full items-center justify-center gap-3 rounded-xl bg-[#ecd3b3] px-6 py-4 font-bold text-[#174f4b] transition hover:bg-white disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {processing ? (
                                    <>
                                        <span className="h-5 w-5 animate-spin rounded-full border-2 border-[#174f4b] border-t-transparent" />
                                        Sending / Envoi en cours...
                                    </>
                                ) : (
                                    "Submit registration / Envoyer l'inscription"
                                )}
                            </button>
                            <p className="mt-4 text-center text-xs text-white/60">
                                The Social Observatory · L'Observatoire Social · المرصد الاجتماعي
                            </p>
                        </div>
                    </form>
                </div>
            </main>
        </>
    );
}