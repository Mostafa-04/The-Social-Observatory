import React, { useEffect, useRef, useState } from "react";
import { useForm } from "@inertiajs/react";
import { Upload, CheckCircle, AlertCircle, X } from "lucide-react";
import { Link } from "@inertiajs/react";
import Nav from "./nav";
import Footer from "./footer";

// ============================================================
// Données des 8 groupes de travail
// ============================================================

const GROUPS = [
    // ========================================================
    // THE FIVE VERTICAL PILLARS
    // ========================================================

    {
        value: "human_capital",
        label: "Human Capital & Work",
        description:
            "Explore education, school and career guidance, technical and vocational education and training, lifelong learning, skills development, employability, NEETs and Neo-NEETs, entrepreneurship, and the informal economy, understood as the majority economy.",
        objectives: [
            "Education & Career Guidance",
            "Technical & Vocational Education and Training",
            "Lifelong Learning & Skills Development",
            "Employability & Labour Market Integration",
            "NEETs & Neo-NEETs",
            "Entrepreneurship",
            "Informal Economy & Decent Work",
        ],
    },

    {
        value: "gender_inclusion",
        label: "Gender, Inclusion & Diverse Abilities",
        description:
            "Examine women's empowerment, the inclusion of persons with disabilities, vulnerable workers, invisible work and care work, and gender-based violence. Promote equal opportunities, social and economic inclusion, and the recognition and protection of all forms of work.",
        objectives: [
            "Women's Empowerment",
            "Disability Inclusion & Accessibility",
            "Vulnerable Workers",
            "Invisible Work & Care Economy",
            "Gender Equality & Equal Opportunities",
            "Gender-Based Violence Prevention",
        ],
    },

    {
        value: "health_social_protection",
        label: "Health, Social Protection & Demographic Transitions",
        description:
            "Analyse public health, social protection systems, demographic dynamics, population ageing, fertility trends, intergenerational solidarity and population well-being. Explore the policies and systems needed to respond to changing demographic and social needs.",
        objectives: [
            "Public Health",
            "Social Protection Systems",
            "Demographic Dynamics & Population Transitions",
            "Ageing & Fertility",
            "Intergenerational Solidarity",
            "Population Well-being",
        ],
    },

    {
        value: "mobility_migration",
        label: "Mobility, Migration & Diaspora",
        description:
            "Study intra-African migration, diaspora engagement, talent circulation, urbanisation and climate-related mobility. Understand the social, economic and demographic dimensions of human mobility and their implications for African societies and territories.",
        objectives: [
            "Intra-African Migration",
            "Diaspora & Talent Circulation",
            "Urbanisation & Human Mobility",
            "Climate-Induced Mobility",
            "Migration Policies & Social Integration",
        ],
    },

    {
        value: "governance_democracy",
        label: "Governance, Democracy & the Social Contract",
        description:
            "Examine trust in institutions, democratic participation and accountability, State–citizen dialogue, civic engagement and youth volunteering. Explore the foundations of legitimate, inclusive and accountable governance and the evolving relationship between institutions and citizens.",
        objectives: [
            "Institutional Trust",
            "Democratic Participation & Accountability",
            "State–Citizen Dialogue",
            "Civic Engagement",
            "Youth Volunteering",
            "The Social Contract",
        ],
    },

    // ========================================================
    // THE THREE CROSS-CUTTING FORCES
    // ========================================================

    {
        value: "ai_technology",
        label: "Artificial Intelligence, Technology & Digital Sovereignty",
        description:
            "Explore who produces, owns, controls and benefits from African data. Examine data sovereignty, digital inclusion, platform economies, mobile money and artificial intelligence applied to public services, including whether AI models trained elsewhere can understand and respond to African realities.",
        objectives: [
            "Artificial Intelligence & Public Services",
            "Data Sovereignty & Governance",
            "Digital Inclusion",
            "Platform Economy & Mobile Money",
            "African Data Ownership & Value Creation",
            "AI & African Realities",
        ],
    },

    {
        value: "climate_sustainability",
        label: "Climate, Sustainability & Environmental Justice",
        description:
            "Examine climate change and environmental challenges in Africa, a continent that contributes the least to global climate change while bearing some of its greatest consequences. Explore climate-induced mobility, food security, green jobs, environmental health and the question of who bears the cost of a transition they did not cause.",
        objectives: [
            "Climate Change & Environmental Justice",
            "Climate-Induced Mobility",
            "Food Security & Climate Resilience",
            "Green Jobs & Just Transition",
            "Environmental Health",
            "Climate Responsibility & Transition Costs",
        ],
    },

    {
        value: "territories_implementation",
        label: "Territories, Legitimacy & Implementation",
        description:
            "Explore how social challenges and public policies differ across territories. Examine who represents local communities, who holds the legitimacy to define progress, how territories produce their own data, and how public policies are received, adapted, transformed or ignored when implemented on the ground.",
        objectives: [
            "Territorial Governance & Representation",
            "Local Legitimacy & Community Participation",
            "Territorial Data Production & Ownership",
            "Public Policy Implementation",
            "Local Adaptation & Transformation",
            "Territorial Inequalities & Development",
        ],
    },
];

const PRESENTATION_MAX = 250;

// ============================================================
// Composant : liste déroulante des pays avec recherche
// ============================================================
function CountrySelect({ value, onChange, options, loading, error }) {
    const [isOpen, setIsOpen] = useState(false);
    const [search, setSearch] = useState("");
    const containerRef = useRef(null);
    const searchRef = useRef(null);

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (containerRef.current && !containerRef.current.contains(e.target)) {
                setIsOpen(false);
                setSearch("");
            }
        };
        document.addEventListener("mousedown", handleClickOutside);
        return () => document.removeEventListener("mousedown", handleClickOutside);
    }, []);

    // Focus automatique sur le champ de recherche à l'ouverture
    useEffect(() => {
        if (isOpen) searchRef.current?.focus();
    }, [isOpen]);

    const filtered = options.filter((c) =>
        c.label.toLowerCase().includes(search.trim().toLowerCase())
    );

    return (
        <div ref={containerRef} className="relative">
            <button
                type="button"
                onClick={() => setIsOpen((o) => !o)}
                disabled={loading}
                className={`flex w-full items-center gap-3 rounded-lg border bg-white p-4 text-left transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#bf5429]/20 disabled:cursor-not-allowed disabled:opacity-60 ${
                    error
                        ? "border-red-500 ring-2 ring-red-200"
                        : "border-[#d6d9d8] hover:border-[#bf5429]/50 focus:border-[#bf5429]"
                }`}
            >
                <span className={`flex-grow truncate ${value ? "text-[#1f2d2d]" : "text-[#5f6967]/60"}`}>
                    {loading ? "Chargement des pays..." : value || "Sélectionnez votre pays"}
                </span>
                <svg
                    className={`h-4 w-4 flex-shrink-0 text-[#5f6967] transition-transform duration-200 ${
                        isOpen ? "rotate-180" : ""
                    }`}
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {isOpen && (
                <div className="absolute z-20 mt-2 w-full overflow-hidden rounded-xl border border-[#d6d9d8] bg-white shadow-2xl">
                    <div className="border-b border-[#d6d9d8] p-2">
                        <input
                            ref={searchRef}
                            type="text"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            placeholder="Rechercher un pays..."
                            className="w-full rounded-lg border border-[#d6d9d8] px-3 py-2 text-sm text-[#1f2d2d] placeholder:text-[#5f6967]/50 focus:border-[#bf5429] focus:outline-none focus:ring-2 focus:ring-[#bf5429]/20"
                        />
                    </div>

                    <ul className="max-h-64 overflow-y-auto py-1">
                        {filtered.length === 0 ? (
                            <li className="px-4 py-3 text-sm text-[#5f6967]">Aucun pays trouvé</li>
                        ) : (
                            filtered.map((c) => (
                                <li key={c.value}>
                                    <button
                                        type="button"
                                        onClick={() => {
                                            onChange(c.value);
                                            setIsOpen(false);
                                            setSearch("");
                                        }}
                                        className={`w-full px-4 py-2.5 text-left text-sm transition-colors duration-150 hover:bg-[#bf5429]/5 ${
                                            c.value === value
                                                ? "bg-[#bf5429]/10 font-semibold text-[#bf5429]"
                                                : "text-[#1f2d2d]"
                                        }`}
                                    >
                                        {c.label}
                                    </button>
                                </li>
                            ))
                        )}
                    </ul>
                </div>
            )}
        </div>
    );
}
// ============================================================
// Composant : liste déroulante des groupes
// ============================================================
function GroupSelect({ value, onChange, options, error }) {
    const [isOpen, setIsOpen] = useState(false);
    const containerRef = useRef(null);

    const selected = options.find((g) => g.value === value);

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (containerRef.current && !containerRef.current.contains(e.target)) {
                setIsOpen(false);
            }
        };
        document.addEventListener("mousedown", handleClickOutside);
        return () => document.removeEventListener("mousedown", handleClickOutside);
    }, []);

    return (
        <div ref={containerRef} className="relative">
            <button
                type="button"
                onClick={() => setIsOpen((o) => !o)}
                className={`flex w-full items-center gap-3 rounded-xl border bg-white p-4 text-left transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#bf5429]/20 ${
                    error
                        ? "border-red-500 ring-2 ring-red-200"
                        : "border-[#d6d9d8] hover:border-[#bf5429]/50 focus:border-[#bf5429]"
                }`}
            >
                <span className={`flex-grow ${selected ? "text-[#1f2d2d] font-medium" : "text-[#5f6967]/60"}`}>
                    {selected ? selected.label : "Sélectionnez un groupe"}
                </span>
                <svg
                    className={`h-4 w-4 flex-shrink-0 text-[#5f6967] transition-transform duration-200 ${
                        isOpen ? "rotate-180" : ""
                    }`}
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            {isOpen && (
                <div className="absolute z-20 mt-2 w-full overflow-hidden rounded-xl border border-[#d6d9d8] bg-white shadow-2xl">
                    <ul className="max-h-80 overflow-y-auto py-1">
                        {options.map((g) => (
                            <li key={g.value}>
                                <button
                                    type="button"
                                    onClick={() => {
                                        onChange(g.value);
                                        setIsOpen(false);
                                    }}
                                    className={`flex w-full flex-col gap-1 px-4 py-3 text-left transition-colors duration-150 hover:bg-[#bf5429]/5 ${
                                        g.value === value ? "bg-[#bf5429]/10" : ""
                                    }`}
                                >
                                    <span
                                        className={`text-sm ${
                                            g.value === value ? "font-semibold text-[#bf5429]" : "text-[#1f2d2d]"
                                        }`}
                                    >
                                        {g.label}
                                    </span>
                                </button>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
        </div>
    );
}

// ============================================================
// Composant : carte du groupe sélectionné
// ============================================================
function SelectedGroupCard({ group }) {
    if (!group) return null;

    return (
        <div
            key={group.value}
            className="rounded-2xl border border-[#bf5429]/20 bg-gradient-to-br from-[#bf5429]/[0.04] to-transparent p-6 animate-[fadeIn_0.4s_ease-out]"
        >
            <div className="flex items-center gap-2 mb-3">
                <span className="flex items-center gap-1.5 rounded-full bg-[#bf5429]/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-[#bf5429]">
                    <svg className="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Groupe sélectionné
                </span>
            </div>

            <h4 className="font-display text-lg font-semibold text-[#1f2d2d] leading-snug">{group.label}</h4>

            <p className="mt-3 text-sm text-[#5f6967] leading-relaxed">{group.description}</p>

            {group.objectives?.length > 0 && (
                <div className="mt-5">
                    <p className="text-xs font-semibold uppercase tracking-wide text-[#324949] mb-3">
                        Objectifs du groupe
                    </p>
                    <ul className="space-y-2.5">
                        {group.objectives.map((obj, i) => (
                            <li key={i} className="flex items-start gap-3">
                                <span className="flex-shrink-0 flex items-center justify-center w-6 h-6 rounded-full bg-[#bf5429] text-white text-xs font-bold mt-0.5">
                                    {i + 1}
                                </span>
                                <span className="text-sm text-[#1f2d2d] leading-relaxed">{obj}</span>
                            </li>
                        ))}
                    </ul>
                </div>
            )}

            <style>{`
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(-8px); }
                    to { opacity: 1; transform: translateY(0); }
                }
            `}</style>
        </div>
    );
}

// ============================================================
// Composant principal : formulaire
// ============================================================
export default function JoinGroupForm() {
    const [cvFileName, setCvFileName] = useState("");
    const [successMessage, setSuccessMessage] = useState(null);

    const { data, setData, post, processing, errors, reset } = useForm({
        group_type: "",
        full_name: "",
        email: "",
        linkedin_url: "",
        cv: null,
        presentation: "",
        expertise_domain: "",
        motivation: "",
        gender: "", // Ajout du champ "gender"
        country: "", // Ajout du champ "country"
        organisation: "", // Ajout du champ "organisation"
        role: "", // Ajout du champ "role"
        phone: "", // Ajout du champ "phone"
    });

    const [countries, setCountries] = useState([]);
    const [loadingCountries, setLoadingCountries] = useState(false);

    /* ---------- Charger les pays ---------- */
    useEffect(() => {
        const controller = new AbortController();

        const loadCountries = async () => {
            setLoadingCountries(true);

            try {
                const response = await fetch(route("api.countries"), {
                    signal: controller.signal,
                    headers: { Accept: "application/json" },
                });

                if (!response.ok) {
                    throw new Error("Erreur lors du chargement des pays.");
                }

                const result = await response.json();

                const list = (result.countries || [])
                    .map((c) => {
                        const name = typeof c === "string" ? c : c.name ?? c.label ?? c.nom;
                        return name ? { value: name, label: name } : null;
                    })
                    .filter(Boolean);

                setCountries(list);
            } catch (error) {
                if (error.name !== "AbortError") {
                    console.error(error);
                    setCountries([]);
                }
            } finally {
                if (!controller.signal.aborted) {
                    setLoadingCountries(false);
                }
            }
        };

        loadCountries();

        return () => controller.abort();
    }, []);

    const selectedGroup = GROUPS.find((g) => g.value === data.group_type);

    const handleCvChange = (e) => {
        const file = e.target.files[0];
        if (file) {
            setData("cv", file);
            setCvFileName(file.name);
        }
    };

    const removeCv = () => {
        setData("cv", null);
        setCvFileName("");
    };

    const submit = (e) => {
        e.preventDefault();
        setSuccessMessage(null);

        post(route("groups.join"), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setSuccessMessage("Votre inscription a été envoyée avec succès.");
                setCvFileName("");
                reset();
            },
        });
    };

    const inputClasses =
        "w-full p-4 rounded-lg border border-[#d6d9d8] bg-white text-[#1f2d2d] placeholder:text-[#5f6967]/50 focus:border-[#bf5429] focus:outline-none focus:ring-2 focus:ring-[#bf5429]/20 transition-all duration-300";

    return (
        <>
        <Nav />
        <div className="mt-16 rounded-2xl bg-white border border-[#d6d9d8]/30 p-8 lg:p-10 shadow-lg">
            <h3 className="font-display text-2xl font-semibold text-[#bf5429] mb-6">Rejoindre un Groupe</h3>

            <form onSubmit={submit} className="space-y-6" encType="multipart/form-data">
                {/* Choix du groupe */}
                <div>
                    <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
                        Choix du groupe <span className="text-[#bf5429]">*</span>
                    </label>
                    <GroupSelect
                        value={data.group_type}
                        onChange={(val) => setData("group_type", val)}
                        options={GROUPS}
                        error={errors.group_type}
                    />
                    {errors.group_type && (
                        <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                            <AlertCircle className="w-4 h-4" />
                            {errors.group_type}
                        </p>
                    )}
                </div>

                {/* Carte du groupe sélectionné */}
                <SelectedGroupCard group={selectedGroup} />

{/* Nom complet + Email */}
<div className="grid gap-6 md:grid-cols-2">
    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
            Nom complet <span className="text-[#bf5429]">*</span>
        </label>
        <input
            type="text"
            required
            value={data.full_name}
            onChange={(e) => setData("full_name", e.target.value)}
            className={inputClasses}
            placeholder="Votre nom complet"
        />
        {errors.full_name && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.full_name}
            </p>
        )}
    </div>

    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
            E-mail <span className="text-[#bf5429]">*</span>
        </label>
        <input
            type="email"
            required
            value={data.email}
            onChange={(e) => setData("email", e.target.value)}
            className={inputClasses}
            placeholder="exemple@email.com"
        />
        {errors.email && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.email}
            </p>
        )}
    </div>
</div>

{/* LinkedIn + Domaine d'expertise */}
<div className="grid gap-6 md:grid-cols-2">
    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
            Lien LinkedIn (optionnel)
        </label>
        <input
            type="url"
            value={data.linkedin_url}
            onChange={(e) => setData("linkedin_url", e.target.value)}
            className={inputClasses}
            placeholder="https://linkedin.com/in/..."
        />
        {errors.linkedin_url && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.linkedin_url}
            </p>
        )}
    </div>

    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
            Domaine d'expertise
        </label>
        <input
            type="text"
            value={data.expertise_domain}
            onChange={(e) => setData("expertise_domain", e.target.value)}
            className={inputClasses}
            placeholder="Ex : Éducation, Santé, Droit..."
        />
    </div>
</div>

{/* Organisation + Rôle */}
<div className="grid gap-6 md:grid-cols-2">
    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Organisation</label>
        <input
            type="text"
            value={data.organisation}
            onChange={(e) => setData("organisation", e.target.value)}
            className={inputClasses}
            placeholder="Nom de votre organisation"
        />
        {errors.organisation && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.organisation}
            </p>
        )}
    </div>

    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Rôle / Fonction</label>
        <input
            type="text"
            value={data.role}
            onChange={(e) => setData("role", e.target.value)}
            className={inputClasses}
            placeholder="Ex : Directeur, Chercheur, Consultant..."
        />
        {errors.role && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.role}
            </p>
        )}
    </div>
</div>

{/* Téléphone + Pays */}
<div className="grid gap-6 md:grid-cols-2">
    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Téléphone</label>
        <input
            type="tel"
            value={data.phone}
            onChange={(e) => setData("phone", e.target.value)}
            className={inputClasses}
            placeholder="+212 6 00 00 00 00"
        />
        {errors.phone && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.phone}
            </p>
        )}
    </div>

    <div>
        <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Pays</label>
        <CountrySelect
            value={data.country}
            onChange={(val) => setData("country", val)}
            options={countries}
            loading={loadingCountries}
            error={errors.country}
        />
        {errors.country && (
            <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
                <AlertCircle className="w-4 h-4" />
                {errors.country}
            </p>
        )}
    </div>
</div>

{/* CV — pleine largeur (upload) */}
<div>
    <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">CV (optionnel)</label>
    <label
        htmlFor="cv-upload"
        className="flex items-center gap-3 w-full p-4 rounded-lg border border-dashed border-[#d6d9d8] bg-white text-[#5f6967] cursor-pointer hover:border-[#bf5429] transition-all duration-300"
    >
        <Upload className="w-5 h-5 text-[#bf5429] flex-shrink-0" />
        <span className="flex-grow truncate">
            {cvFileName || "Cliquez pour téléverser votre CV"}
        </span>
        {cvFileName && (
            <button
                type="button"
                onClick={(e) => {
                    e.preventDefault();
                    removeCv();
                }}
                className="flex-shrink-0 hover:bg-[#f8f9f8] rounded p-1"
            >
                <X className="w-4 h-4" />
            </button>
        )}
    </label>
    <input
        id="cv-upload"
        type="file"
        accept=".pdf,.doc,.docx"
        onChange={handleCvChange}
        className="hidden"
    />
    <p className="mt-1 text-xs text-[#5f6967]">
        Formats acceptés : PDF, DOC, DOCX (max 10 Mo)
    </p>
    {errors.cv && (
        <p className="mt-2 text-sm text-red-600 flex items-center gap-1">
            <AlertCircle className="w-4 h-4" />
            {errors.cv}
        </p>
    )}
    <div className="mt-4">
       <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Genre</label>
         <select
            value={data.gender}
            onChange={(e) => setData("gender", e.target.value)}
            className={`${inputClasses} mt-1`}>
            <option value="">Sélectionnez votre genre</option>
            <option value="H">Homme</option>
            <option value="F">Femme</option>
        </select>
    </div>
</div>

                {/* Présentation */}
                <div>
                    <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">
                        Présentez-vous <span className="text-[#bf5429]">*</span>
                    </label>
                    <textarea
                        required
                        rows={4}
                        maxLength={PRESENTATION_MAX}
                        value={data.presentation}
                        onChange={(e) => setData("presentation", e.target.value)}
                        className={`${inputClasses} resize-none`}
                        placeholder="Quelques mots sur vous..."
                    />
                    <div className="mt-1 flex justify-end">
                        <span className="text-xs text-[#5f6967]">
                            {data.presentation.length}/{PRESENTATION_MAX} caractères
                        </span>
                    </div>
                    {errors.presentation && (
                        <p className="mt-1 text-sm text-red-600 flex items-center gap-1">
                            <AlertCircle className="w-4 h-4" />
                            {errors.presentation}
                        </p>
                    )}
                </div>

                {/* Motivation */}
                <div>
                    <label className="mb-2 block text-sm font-semibold text-[#1f2d2d]">Motivation</label>
                    <textarea
                        rows={4}
                        value={data.motivation}
                        onChange={(e) => setData("motivation", e.target.value)}
                        className={`${inputClasses} resize-none`}
                        placeholder="Pourquoi souhaitez-vous rejoindre ce groupe ?"
                    />
                </div>

                <div className="flex justify-end items-center gap-4">
                    {/* Annuler */}
                    <Link
                        href={route("client.home")}
                        className="rounded-lg border border-[#d6d9d8] bg-white px-6 py-4 font-semibold text-[#5f6967] transition-all duration-300 hover:border-[#bf5429] hover:text-[#bf5429] hover:shadow-md"
                    >
                        Annuler
                    </Link>

                    {/* S'inscrire */}
                    <button
                        type="submit"
                        disabled={processing}
                        className="rounded-lg bg-gradient-to-r from-[#1f2d2d] to-[#2a3a3a] px-6 py-4 font-semibold text-white transition-all duration-300 hover:from-[#bf5429] hover:to-[#a83f1f] hover:shadow-lg hover:shadow-[#bf5429]/30 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {processing ? "Envoi en cours..." : "S'inscrire au groupe"}
                    </button>
                </div>

                {successMessage && (
                    <div className="p-4 rounded-lg bg-green-50 border-2 border-green-300 flex items-start gap-3">
                        <CheckCircle className="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" />
                        <p className="text-sm font-medium text-green-800">{successMessage}</p>
                    </div>
                )}
            </form>
        </div>
        <Footer />
        </>
    );
}