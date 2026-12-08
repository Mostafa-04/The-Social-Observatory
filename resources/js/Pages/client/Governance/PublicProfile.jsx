import React from "react";
import { Head } from "@inertiajs/react";

const languageNames = {
    fr: "Français",
    en: "English",
    ar: "العربية",
    es: "Español",
    pt: "Português",
};

const Dots = () => (
    <div className="flex items-center gap-1.5">
        {[0, 1, 2].map((i) => (
            <span key={i} className="h-1.5 w-1.5 rounded-full bg-[#e0592a]" />
        ))}
    </div>
);

const Block = ({ fr, en, children }) => (
    <section className="mt-10 first:mt-0">
        <div className="mb-4">
            <h3 className="text-lg font-bold text-[#174f4b]">{fr}</h3>
            <div className="mt-1 flex items-center gap-3">
                <span className="text-sm text-[#e0592a]">{en}</span>
                <Dots />
            </div>
        </div>
        {children}
    </section>
);

export default function PublicProfile({ member }) {
    const expertise = member.expertise ?? [];

    // codes -> noms lisibles, "other" remplacé par la langue saisie
    const languages = (member.languages ?? [])
        .map((code) =>
            code === "other" ? member.language_other : languageNames[code]
        )
        .filter(Boolean);

    const description = (member.biography || "").substring(0, 160);
    const pageTitle = `${member.name} - ${member.title}`;

    return (
        <>
            <Head title={`${member.name} - The Social Observatory`}>
                <meta name="description" content={description} />

                <meta property="og:type" content="profile" />
                <meta property="og:title" content={pageTitle} />
                <meta property="og:description" content={description} />
                <meta property="og:image" content={member.photo} />
                <meta property="og:url" content={member.url} />
                <meta property="og:site_name" content="The Social Observatory" />

                <meta name="twitter:card" content="summary_large_image" />
                <meta name="twitter:title" content={pageTitle} />
                <meta name="twitter:description" content={description} />
                <meta name="twitter:image" content={member.photo} />
            </Head>

            <div className="min-h-screen bg-[#fdf6ee] pb-16">
                {/* Banner */}
                <div className="w-full bg-[#fdf6ee]">
                    <img
                        src="/governance-banner.jpg"
                        alt="The Social Observatory"
                        className="w-full h-auto max-h-80 object-cover object-center"
                    />
                    <div className="h-1.5 w-full bg-gradient-to-r from-[#174f4b] via-[#ecd3b3] to-[#e0592a]" />
                </div>

                <div className="max-w-4xl mx-auto px-4 mt-8">
                    <article className="overflow-hidden rounded-2xl border border-[#ecd3b3] bg-white shadow-md">
                        {/* Header */}
                        <header className="relative bg-gradient-to-br from-[#174f4b] to-[#0f3a37] px-6 py-10 sm:px-10">
                            <div className="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-[#e0592a]/20" />
                            <div className="absolute -bottom-12 left-1/3 h-32 w-32 rounded-full bg-[#ecd3b3]/10" />

                            <div className="relative flex flex-col items-center gap-6 sm:flex-row sm:items-center">
                                <img
                                    src={member.photo}
                                    alt={member.name}
                                    className="h-36 w-36 shrink-0 rounded-full border-4 border-white object-cover shadow-xl sm:h-44 sm:w-44 bg-gray-100"
                                />

                                <div className="text-center sm:text-left">
                                    <span className="inline-block rounded-full bg-white/10 px-3 py-1 text-xs font-medium uppercase tracking-widest text-[#ecd3b3]">
                                        Governance Member · Membre de gouvernance
                                    </span>
                                    <h1 className="mt-3 text-2xl font-bold text-white sm:text-4xl">
                                        {member.name}
                                    </h1>
                                    <p className="mt-2 text-lg text-[#f3a27c] sm:text-xl">
                                        {member.title}
                                    </p>
                                    <p className="mt-3 text-sm text-white/70">
                                        The Social Observatory · L’Observatoire Social
                                    </p>
                                </div>
                            </div>
                        </header>

                        <div className="h-1.5 bg-gradient-to-r from-[#e0592a] via-[#ecd3b3] to-[#174f4b]" />

                        {/* Content */}
                        <div className="p-6 sm:p-10">
                            {member.biography && (
                                <Block fr="Biographie" en="Biography">
                                    <p
                                        dir="auto"
                                        className="whitespace-pre-line leading-8 text-gray-700"
                                    >
                                        {member.biography}
                                    </p>
                                </Block>
                            )}

                            {expertise.length > 0 && (
                                <Block fr="Domaines d’expertise" en="Areas of Expertise">
                                    <div className="flex flex-wrap gap-2">
                                        {expertise.map((item) => (
                                            <span
                                                key={item}
                                                className="rounded-full border border-[#174f4b]/20 bg-[#174f4b]/5 px-4 py-2 text-sm font-medium text-[#174f4b]"
                                            >
                                                {item}
                                            </span>
                                        ))}
                                    </div>
                                </Block>
                            )}

                            {languages.length > 0 && (
                                <Block fr="Langues de communication" en="Preferred Languages">
                                    <div className="flex flex-wrap gap-2">
                                        {languages.map((lang) => (
                                            <span
                                                key={lang}
                                                className="rounded-full border border-[#e0592a]/30 bg-[#e0592a]/5 px-4 py-2 text-sm font-medium text-[#b8421a]"
                                            >
                                                {lang}
                                            </span>
                                        ))}
                                    </div>
                                </Block>
                            )}
                        </div>

                        {/* Footer */}
                        <footer className="border-t border-[#ecd3b3] bg-[#fdf6ee] px-6 py-5 text-center">
                            <div className="flex justify-center">
                                <Dots />
                            </div>
                            <p className="mt-3 text-xs text-gray-500">
                                The Social Observatory · L’Observatoire Social · المرصد الاجتماعي
                            </p>
                        </footer>
                    </article>
                </div>
            </div>
        </>
    );
}