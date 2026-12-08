import React, { useEffect, useState } from "react";
import { Head, useForm } from "@inertiajs/react";
import Swal from "sweetalert2";

const expertiseOptions = [
    "Social Development", "Governance and Democracy", "Human Capital",
    "Gender Inclusion", "Health and Social Protection", "Mobility and Migration",
    "Public Policy", "Research and Analysis", "Economics", "Education", "Other",
];

const languageOptions = [
    { value: "fr", label: "Français / French" },
    { value: "en", label: "English / Anglais" },
    { value: "ar", label: "العربية / Arabe" },
    { value: "es", label: "Español / Spanish" },
    { value: "pt", label: "Português / Portuguese" },
    { value: "other", label: "Autre / Other" },
];

const initialData = {
    full_name: "",
    email: "",
    professional_title: "",
    expertise: [],
    expertise_other: "",
    biography: "",
    photo: null,
    preferred_languages: ["fr"],
    preferred_language_other: "",
    publication_consent: false,
};

const swalBase = {
    confirmButtonColor: "#174f4b",
    customClass: { popup: "rounded-2xl" },
};

// Échappe le HTML avant de l'injecter dans SweetAlert2
const esc = (s) =>
    String(s).replace(/[&<>"']/g, (c) => ({
        "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;",
    }[c]));

const Dots = () => (
    <div className="flex items-center justify-center gap-1.5 my-3">
        <span className="h-px w-10 bg-[#ecd3b3]" />
        {[0, 1, 2].map((i) => (
            <span key={i} className="h-1.5 w-1.5 rounded-full bg-[#e0592a]" />
        ))}
        <span className="h-px w-10 bg-[#ecd3b3]" />
    </div>
);

const Label = ({ fr, en, required }) => (
    <label className="block mb-3">
        <span className="block font-semibold text-[#174f4b] leading-snug">
            {fr} {required && <span className="text-[#e0592a]">*</span>}
        </span>
        <span className="block text-sm text-[#e0592a]/80 mt-0.5">{en}</span>
    </label>
);

const Section = ({ number, title, children }) => (
    <section className="rounded-2xl border border-[#ecd3b3] bg-white p-5 sm:p-6 shadow-sm">
        <div className="flex items-center gap-3 mb-5">
            <span className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#174f4b] text-white text-sm font-bold ring-4 ring-[#174f4b]/10">
                {number}
            </span>
            <h2 className="text-lg font-bold text-[#174f4b]">{title}</h2>
        </div>
        <div className="space-y-6">{children}</div>
    </section>
);

const Err = ({ children }) =>
    children ? (
        <p className="text-[#c0392b] text-sm mt-1.5 flex items-center gap-1">
            <span>⚠</span> {children}
        </p>
    ) : null;

const CheckCard = ({ checked, onChange, children }) => (
    <label
        className={`flex items-center gap-3 rounded-xl border px-4 py-3 cursor-pointer transition select-none
        ${checked
            ? "border-[#174f4b] bg-[#174f4b]/5 shadow-sm"
            : "border-[#ecd3b3] hover:border-[#e0592a]/50 hover:bg-[#fdf6ee]"}`}>
        <input type="checkbox"
            className="h-4 w-4 rounded border-gray-300 text-[#174f4b] focus:ring-[#174f4b]"
            checked={checked}
            onChange={onChange} />
        <span className={checked ? "font-medium text-[#174f4b]" : "text-gray-700"}>
            {children}
        </span>
    </label>
);

export default function Register() {
    const { data, setData, post, processing, errors, progress, reset, clearErrors } =
        useForm(initialData);

    // Pour réinitialiser l'input file après un succès
    const [fileKey, setFileKey] = useState(0);
    // Aperçu de la photo
    const [preview, setPreview] = useState(null);

    const hasErrors = Object.keys(errors).length > 0;
    const otherSelected = data.expertise.includes("Other");
    const otherLangSelected = data.preferred_languages.includes("other");

    useEffect(() => {
        if (hasErrors) window.scrollTo({ top: 0, behavior: "smooth" });
    }, [errors]);

    useEffect(() => {
        if (!data.photo) {
            setPreview(null);
            return;
        }
        const url = URL.createObjectURL(data.photo);
        setPreview(url);
        return () => URL.revokeObjectURL(url);
    }, [data.photo]);

    const submit = (e) => {
        e.preventDefault();

        post(route("governance.store"), {
            forceFormData: true,
            preserveScroll: true,

            onSuccess: (page) => {
                const flash = page.props.flash || {};

                // Enregistrement réussi (l'email peut avoir échoué)
                if (flash.success) {
                    reset();
                    clearErrors();
                    setFileKey((k) => k + 1);

                    Swal.fire({
                        ...swalBase,
                        icon: flash.error ? "warning" : "success",
                        title: "Inscription enregistrée / Registration saved",
                        html: flash.error
                            ? `<p>${esc(flash.success)}</p><p style="margin-top:10px;color:#b8421a">${esc(flash.error)}</p>`
                            : `<p>${esc(flash.success)}</p>`,
                        confirmButtonText: "OK",
                    });
                    return;
                }

                // Échec de l'enregistrement en base (les données restent dans le formulaire)
                if (flash.error) {
                    Swal.fire({
                        ...swalBase,
                        icon: "error",
                        title: "Erreur / Error",
                        text: flash.error,
                        confirmButtonColor: "#e0592a",
                        confirmButtonText: "Réessayer / Retry",
                    });
                }
            },

            // Erreurs de validation Laravel
            onError: (errs) => {
                Swal.fire({
                    ...swalBase,
                    icon: "error",
                    title: "Veuillez corriger / Please correct",
                    html: `<ul style="text-align:left;font-size:14px;padding-left:18px;list-style:disc">
                        ${Object.values(errs).map((m) => `<li>${esc(m)}</li>`).join("")}
                    </ul>`,
                    confirmButtonColor: "#e0592a",
                    confirmButtonText: "OK",
                });
            },
        });
    };

    const toggleExpertise = (value) => {
        const selected = data.expertise.includes(value);
        setData((prev) => ({
            ...prev,
            expertise: selected
                ? prev.expertise.filter((i) => i !== value)
                : [...prev.expertise, value],
            expertise_other: value === "Other" && selected ? "" : prev.expertise_other,
        }));
    };

    const toggleLanguage = (value) => {
        const selected = data.preferred_languages.includes(value);
        setData((prev) => ({
            ...prev,
            preferred_languages: selected
                ? prev.preferred_languages.filter((i) => i !== value)
                : [...prev.preferred_languages, value],
            preferred_language_other:
                value === "other" && selected ? "" : prev.preferred_language_other,
        }));
    };

    const input =
        "w-full rounded-xl border border-[#ecd3b3] bg-[#fdf6ee]/60 px-4 py-3 text-gray-800 placeholder-gray-400 transition focus:border-[#174f4b] focus:bg-white focus:outline-none focus:ring-4 focus:ring-[#174f4b]/10";

    return (
        <>
            <Head title="Governance Members - Registration" />

            <div className="min-h-screen pb-16 bg-[#fdf6ee]">
                {/* Banner */}
                <div className="w-full bg-[#fdf6ee]">
                    <img
                        src="/governance-banner.jpg"
                        alt="The Social Observatory"
                        className="w-full h-auto max-h-80 object-cover object-center"
                    />
                    <div className="h-1.5 w-full bg-gradient-to-r from-[#174f4b] via-[#ecd3b3] to-[#e0592a]" />
                </div>

                <div className="max-w-3xl mx-auto px-4 mt-8">
                    {hasErrors && (
                        <div className="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <h3 className="font-semibold text-red-700 mb-2">
                                Veuillez corriger / Please correct the following errors:
                            </h3>
                            <ul className="list-disc pl-5 text-sm text-red-600">
                                {Object.entries(errors).map(([field, message]) => (
                                    <li key={field}>{message}</li>
                                ))}
                            </ul>
                        </div>
                    )}

                    {/* Intro */}
                    <div className="rounded-2xl bg-white border border-[#ecd3b3] shadow-md overflow-hidden mb-6">
                        <div className="h-1.5 bg-gradient-to-r from-[#e0592a] to-[#ecd3b3]" />
                        <div className="p-6 sm:p-8">
                            <h1 className="text-center text-2xl sm:text-3xl font-bold text-[#174f4b]">
                                Instances de Gouvernance
                            </h1>
                            <p className="text-center text-sm font-medium text-[#e0592a] mt-1">
                                Governance Bodies — Member Registration
                            </p>
                            <Dots />

                            <div className="text-sm text-gray-600 leading-relaxed space-y-3 mt-4">
                                <p>
                                    Dans le cadre de la mise en place de la gouvernance de
                                    L’Observatoire Social, nous vous invitons à renseigner ce
                                    formulaire afin de recueillir les informations relatives à
                                    votre parcours, vos domaines d’expertise et les éléments que
                                    vous souhaitez voir valorisés dans le cadre de votre
                                    engagement. Cette démarche constitue une première étape
                                    préparatoire à l’onboarding des membres de nos Instances de
                                    Gouvernance.
                                </p>
                                <p className="text-gray-500 border-l-2 border-[#e0592a] pl-3">
                                    As part of the establishment of The Social Observatory’s
                                    governance, we invite you to complete this form to collect
                                    information about your professional background, areas of
                                    expertise, and the elements you would like to be highlighted.
                                    This is a preliminary step towards the onboarding of members
                                    of our Governance Bodies.
                                </p>
                                <p className="text-xs text-[#e0592a] font-medium">
                                    * Indique une question obligatoire / Required
                                </p>
                            </div>
                        </div>
                    </div>

                    <form onSubmit={submit} className="space-y-6">
                        {/* 1. Identité */}
                        <Section number="1" title="Identité / Identity">
                            <div>
                                <Label fr="Nom complet" en="Full name" required />
                                <input type="text" className={input} value={data.full_name}
                                    onChange={(e) => setData("full_name", e.target.value)} required />
                                <Err>{errors.full_name}</Err>
                            </div>

                            <div>
                                <Label fr="Adresse e-mail" en="Email address" required />
                                <input type="email" className={input} value={data.email}
                                    onChange={(e) => setData("email", e.target.value)} required />
                                <Err>{errors.email}</Err>
                            </div>
                        </Section>

                        {/* 2. Profil professionnel */}
                        <Section number="2" title="Profil professionnel / Professional profile">
                            <div>
                                <Label
                                    fr="Quel titre ou intitulé professionnel souhaitez-vous voir apparaître sur votre visuel de présentation ?"
                                    en="What title or professional designation would you like to appear on your presentation visual?"
                                    required />
                                <input type="text" className={input} value={data.professional_title}
                                    onChange={(e) => setData("professional_title", e.target.value)}
                                    placeholder="Professeur, Chercheur, Expert... / Professor, Researcher, Expert..."
                                    required />
                                <Err>{errors.professional_title}</Err>
                            </div>

                            <div>
                                <Label
                                    fr="Quels domaines d'expertise souhaitez-vous mettre en avant sur votre visuel de présentation ?"
                                    en="Which areas of expertise would you like to highlight on your presentation visual?" />
                                <div className="grid sm:grid-cols-2 gap-3">
                                    {expertiseOptions.map((item) => (
                                        <CheckCard key={item}
                                            checked={data.expertise.includes(item)}
                                            onChange={() => toggleExpertise(item)}>
                                            {item}
                                        </CheckCard>
                                    ))}
                                </div>

                                {otherSelected && (
                                    <div className="mt-4 rounded-xl border border-[#e0592a]/30 bg-[#e0592a]/5 p-4">
                                        <Label
                                            fr="Veuillez préciser vos autres domaines d'expertise"
                                            en="Please specify your other areas of expertise"
                                            required />
                                        <input type="text" className={input}
                                            value={data.expertise_other}
                                            onChange={(e) => setData("expertise_other", e.target.value)}
                                            placeholder="Ex : Climate, Urban Planning... / Ex : Climat, Urbanisme..."
                                            maxLength={255}
                                            autoFocus
                                            required />
                                        <Err>{errors.expertise_other}</Err>
                                    </div>
                                )}
                                <Err>{errors.expertise}</Err>
                            </div>

                            <div>
                                <Label
                                    fr="Merci de partager une courte biographie mettant en lumière les éléments que vous souhaitez valoriser sur votre profil au sein du site de l’Observatoire Social."
                                    en="Please share a short biography highlighting the key elements you would like to feature on your profile on The Social Observatory’s website."
                                    required />
                                <textarea rows="6" className={input} value={data.biography}
                                    maxLength={3000}
                                    onChange={(e) => setData("biography", e.target.value)} required />
                                <p className="text-xs text-gray-400 text-right mt-1">
                                    {data.biography.length}/3000
                                </p>
                                <Err>{errors.biography}</Err>
                            </div>
                        </Section>

                        {/* 3. Photo & communication */}
                        <Section number="3" title="Photo & communication">
                            <div>
                                <Label
                                    fr="Veuillez joindre une photo professionnelle de haute qualité destinée à votre visuel de présentation et à votre profil."
                                    en="Kindly upload a high-quality professional photograph for your presentation visual and your profile."
                                    required />

                                <div className="flex flex-col sm:flex-row items-center gap-4 rounded-xl border-2 border-dashed border-[#ecd3b3] bg-[#fdf6ee]/60 p-4 hover:border-[#e0592a]/60 transition">
                                    {preview ? (
                                        <img src={preview} alt="preview"
                                            className="h-24 w-24 rounded-full object-cover ring-4 ring-[#174f4b]/15" />
                                    ) : (
                                        <div className="flex h-24 w-24 items-center justify-center rounded-full bg-[#174f4b]/10 text-3xl text-[#174f4b]">
                                            👤
                                        </div>
                                    )}
                                    <div className="flex-1 w-full">
                                        <input key={fileKey} type="file" accept="image/jpeg,image/png,image/webp"
                                            className="block w-full text-sm text-gray-600
                                            file:mr-4 file:rounded-lg file:border-0 file:bg-[#174f4b] file:px-4 file:py-2.5
                                            file:text-sm file:font-semibold file:text-white hover:file:bg-[#0f3a37] file:cursor-pointer"
                                            onChange={(e) => setData("photo", e.target.files[0] ?? null)} required />
                                        <p className="text-gray-500 text-xs mt-2">
                                            JPG, PNG, WEBP — 10 MB max.
                                        </p>
                                    </div>
                                </div>

                                {progress && (
                                    <div className="mt-3 h-2 w-full overflow-hidden rounded-full bg-[#ecd3b3]/50">
                                        <div className="h-full bg-[#e0592a] transition-all"
                                            style={{ width: `${progress.percentage}%` }} />
                                    </div>
                                )}
                                <Err>{errors.photo}</Err>
                            </div>

                            {/* Langues (choix multiple) */}
                            <div>
                                <Label
                                    fr="Quelle(s) langue(s) préférez-vous pour nos échanges et communications ? (plusieurs choix possibles)"
                                    en="Which language(s) do you prefer for our exchanges and communications? (multiple choices allowed)"
                                    required />
                                <div className="grid sm:grid-cols-2 gap-3">
                                    {languageOptions.map((lang) => (
                                        <CheckCard key={lang.value}
                                            checked={data.preferred_languages.includes(lang.value)}
                                            onChange={() => toggleLanguage(lang.value)}>
                                            {lang.label}
                                        </CheckCard>
                                    ))}
                                </div>

                                {otherLangSelected && (
                                    <div className="mt-4 rounded-xl border border-[#e0592a]/30 bg-[#e0592a]/5 p-4">
                                        <Label
                                            fr="Précisez l'autre langue"
                                            en="Please specify the other language"
                                            required />
                                        <input type="text" className={input}
                                            placeholder="Précisez / Please specify"
                                            value={data.preferred_language_other}
                                            onChange={(e) => setData("preferred_language_other", e.target.value)}
                                            maxLength={100}
                                            required />
                                        <Err>{errors.preferred_language_other}</Err>
                                    </div>
                                )}
                                <Err>{errors.preferred_languages}</Err>
                            </div>
                        </Section>

                        {/* Consent */}
                        <div className="rounded-2xl border border-[#174f4b]/20 bg-[#174f4b]/5 p-5">
                            <label className="flex gap-3 items-start cursor-pointer">
                                <input type="checkbox"
                                    className="mt-1 h-5 w-5 rounded border-gray-300 text-[#174f4b] focus:ring-[#174f4b]"
                                    checked={data.publication_consent}
                                    onChange={(e) => setData("publication_consent", e.target.checked)}
                                    required />
                                <span className="text-sm text-gray-700 leading-relaxed">
                                    J’autorise The Social Observatory à afficher mes informations
                                    professionnelles et ma photographie sur son site web et ses
                                    supports de présentation.
                                    <span className="block text-gray-500 mt-1">
                                        I authorize The Social Observatory to display my professional
                                        information and photograph on its website and public
                                        presentation materials.
                                    </span>
                                </span>
                            </label>
                            <Err>{errors.publication_consent}</Err>
                        </div>

                        <button type="submit"
                            disabled={processing || data.preferred_languages.length === 0}
                            className="w-full rounded-xl bg-gradient-to-r from-[#174f4b] to-[#0f3a37] px-6 py-4 text-base font-semibold text-white shadow-lg transition hover:shadow-xl hover:from-[#0f3a37] hover:to-[#0f3a37] focus:outline-none focus:ring-4 focus:ring-[#174f4b]/30 disabled:cursor-not-allowed disabled:opacity-50">
                            {processing ? "Envoi... / Submitting..." : "Envoyer / Submit registration"}
                        </button>

                        <div className="pt-2">
                            <Dots />
                            <p className="text-center text-xs text-gray-500">
                                The Social Observatory · L’Observatoire Social · المرصد الاجتماعي
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </>
    );
}