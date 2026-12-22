import React from "react";
import { Head } from "@inertiajs/react";

const languageNames = {
    fr: "Français",
    en: "English",
    ar: "العربية",
    pt: "Português",
    sw: "Swahili",
    es: "Español",
    other: "Autre / Other",
};

const Block = ({ fr, en, children }) => (
    <section className="border-t border-[#ecd3b3] py-7 first:border-t-0">
        <h2 className="text-lg font-bold text-[#174f4b]">{fr}</h2>
        <p className="mb-4 text-sm text-[#b8421a]">{en}</p>
        {children}
    </section>
);

const Tags = ({ items }) => (
    <ul className="flex flex-wrap gap-2">
        {items.map((item) => (
            <li
                key={item}
                className="rounded-full border border-[#174f4b]/20 bg-[#174f4b]/5 px-4 py-2 text-sm text-[#174f4b]"
            >
                {item}
            </li>
        ))}
    </ul>
);

const Text = ({ children }) => (
    <p dir="auto" className="whitespace-pre-line leading-8 text-gray-700">
        {children}
    </p>
);

export default function PublicProfile({ member }) {
    const languages = (member.languages ?? []).map((c) => languageNames[c] ?? c);
    const description = (member.bio_fr || member.bio_en || "").slice(0, 160);
    const pageTitle = [member.name, member.title].filter(Boolean).join(" - ");

    const details = [
        ["Instance", member.instance],
        ["Comité", member.committee],
        ["Fonction", member.position],
        ["Organisation", member.organization],
        ["Pays", member.country],
        ["Région africaine", member.region],
        ["Langue préférée", languageNames[member.preferred] ?? member.preferred],
        ["Disponibilité", member.availability],
    ].filter(([, value]) => value);

    const lists = [
        ["Domaines d’expertise", "Areas of expertise", member.expertise],
        ["Compétences", "Skills", member.skills],
        ["Secteurs d’exercice", "Sectors", member.sectors],
        ["Langues de travail", "Working languages", languages],
    ].filter(([, , items]) => items?.length);

    const links = [
        ["LinkedIn", member.linkedin],
        ["Publications / Site web", member.publications],
    ].filter(([, url]) => /^https?:\/\//i.test(url ?? ""));

    return (
        <>
            <Head title={`${member.name} - The Social Observatory`}>
                <meta name="description" content={description} />
                <meta property="og:type" content="profile" />
                <meta property="og:title" content={pageTitle} />
                <meta property="og:description" content={description} />
                <meta property="og:url" content={member.url} />
                {member.photo && <meta property="og:image" content={member.photo} />}
            </Head>

            <main className="min-h-screen bg-[#fdf6ee] px-3 py-3 sm:px-6 sm:py-6">
                <div className="mx-auto max-w-5xl">
                    <img
                        src="/governance-hero.png"
                        alt="The Social Observatory"
                        className="block h-auto w-full rounded-2xl sm:rounded-3xl"
                    />

                    <article className="mt-5 overflow-hidden rounded-2xl border border-[#ecd3b3] bg-white">
                        <header className="flex flex-col items-center gap-6 bg-[#174f4b] px-6 py-8 text-center sm:flex-row sm:px-10 sm:text-left">
                            {member.photo && (
                                <img
                                    src={member.photo}
                                    alt={member.name}
                                    className="h-36 w-36 shrink-0 rounded-2xl border-4 border-white object-cover sm:h-44 sm:w-44"
                                />
                            )}
                            <div className="min-w-0">
                                <h1 className="break-words text-2xl font-bold text-white sm:text-4xl">
                                    {member.name}
                                </h1>
                                <p className="mt-2 text-lg text-[#ecd3b3]">{member.title}</p>
                                <p className="mt-2 text-sm text-white/70">
                                    Membre de gouvernance / Governance member
                                </p>
                            </div>
                        </header>

                        <div className="grid gap-x-10 px-6 py-4 sm:px-10 lg:grid-cols-[minmax(0,1fr)_260px]">
                            <div className="min-w-0 lg:order-1">
                                {member.bio_fr && (
                                    <Block fr="Biographie" en="Biography">
                                        <Text>{member.bio_fr}</Text>
                                    </Block>
                                )}
                                {member.bio_en && (
                                    <Block fr="Biographie en anglais" en="English biography">
                                        <Text>{member.bio_en}</Text>
                                    </Block>
                                )}
                                {member.bio_long && (
                                    <Block fr="Parcours détaillé" en="Full biography">
                                        <Text>{member.bio_long}</Text>
                                    </Block>
                                )}
                                {lists.map(([fr, en, items]) => (
                                    <Block key={fr} fr={fr} en={en}>
                                        <Tags items={items} />
                                    </Block>
                                ))}
                            </div>

                            <aside className="py-7 lg:order-2">
                                <dl className="space-y-4 rounded-xl bg-[#fdf6ee] p-5">
                                    {details.map(([label, value]) => (
                                        <div key={label}>
                                            <dt className="text-xs text-gray-500">{label}</dt>
                                            <dd className="break-words font-semibold text-gray-800">
                                                {value}
                                            </dd>
                                        </div>
                                    ))}
                                </dl>
                                {links.map(([label, url]) => (
                                    <a
                                        key={label}
                                        href={url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="mt-3 block rounded-xl bg-[#174f4b] px-4 py-3 text-center text-sm font-semibold text-white hover:bg-[#0f3a37]"
                                    >
                                        {label}
                                    </a>
                                ))}
                            </aside>
                        </div>

                        <footer className="border-t border-[#ecd3b3] px-6 py-5 text-center text-xs text-gray-500">
                            The Social Observatory / L’Observatoire Social / المرصد الاجتماعي
                        </footer>
                    </article>
                </div>
            </main>
        </>
    );
}