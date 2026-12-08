
import React from "react";


import { Head, usePage } from "@inertiajs/react";

export default function ShareProfile({ member, flash: flashProp }) {
    const flash = flashProp; 

    const profileUrl = member.url;

    const shareText = `I am pleased to share my engagement with The Social Observatory.

As a ${member.title}, my areas of expertise include ${member.expertise.join(", ")}.

Discover my professional profile and learn more about my engagement:

${profileUrl}

#TheSocialObservatory #Governance #SocialDevelopment`;

    const encodedUrl = encodeURIComponent(profileUrl);
    const encodedText = encodeURIComponent(shareText);

    const platforms = [
        {
            name: "LinkedIn",
            url: `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`,
            color: "#0A66C2",
        },
        {
            name: "Facebook",
            url: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
            color: "#1877F2",
        },
        {
            name: "X / Twitter",
            url: `https://twitter.com/intent/tweet?text=${encodedText}`,
            color: "#000000",
        },
    ];

    const copyText = async () => {
        await navigator.clipboard.writeText(shareText);
        alert("Post copied successfully!");
    };

    const copyLink = async () => {
        await navigator.clipboard.writeText(profileUrl);
        alert("Profile link copied!");
    };

    const shareNative = async () => {
        if (navigator.share) {
            await navigator.share({
                title: `${member.name} - The Social Observatory`,
                text: shareText,
                url: profileUrl,
            });
        } else {
            await copyText();
        }
    };

    return (
        <>
            <Head title={`${member.name} - The Social Observatory`}>
    <meta property="og:type" content="profile" />
    <meta property="og:title" content={`${member.name} - ${member.title}`} />
    <meta property="og:description" content={member.expertise.join(", ")} />
    <meta property="og:image" content={member.photo} />
    <meta property="og:url" content={member.url} />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content={`${member.name} - ${member.title}`} />
    <meta name="twitter:image" content={member.photo} />
</Head>

            <div className="min-h-screen bg-gray-50 py-12 px-4">

                <div className="max-w-3xl mx-auto">

                    <div className="bg-white rounded-2xl shadow-sm p-8">

                        <div className="text-center">

                            <div className="text-4xl mb-4">🎉</div>

                            <h1 className="text-3xl font-bold text-[#174f4b]">
                                Registration Successful!
                            </h1>

                            <p className="text-gray-500 mt-3">
                                Your information has been successfully submitted.
                                You can now share your profile.
                            </p>

                        </div>


{flash?.success && (
    <div className="mb-6 bg-green-50 border border-green-200 text-green-800 p-4 rounded-lg">
        <div className="font-semibold">
            Registration successful!
        </div>

        <p className="text-sm mt-1">
            {flash.success}
        </p>
    </div>
)}

{flash?.error && (
    <div className="mb-6 bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-lg text-sm">
        {flash.error}
    </div>
)}


                        <div className="border rounded-xl p-6 mt-8">

                            <div className="flex flex-col sm:flex-row gap-5 items-center">

                                <img
                                    src={member.photo}
                                    alt={member.name}
                                    className="w-28 h-28 rounded-full object-cover"
                                />

                                <div className="text-center sm:text-left">
                                    <h2 className="text-xl font-bold">
                                        {member.name}
                                    </h2>

                                    <p className="text-[#bf5429] mt-1">
                                        {member.title}
                                    </p>

                                    <p className="text-sm text-gray-500 mt-2">
                                        The Social Observatory
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div className="mt-8">

                            <h2 className="font-bold text-lg mb-3">
                                Your suggested social media post
                            </h2>

                            <textarea
                                readOnly
                                value={shareText}
                                className="w-full min-h-48 border rounded-xl p-4 text-sm leading-7"
                            />

                            <button
                                onClick={copyText}
                                className="mt-3 border px-5 py-3 rounded-lg"
                            >
                                Copy post text
                            </button>

                        </div>

                        <div className="mt-8">

                            <h2 className="font-bold text-lg mb-4">
                                Choose where to share
                            </h2>

                            <div className="grid sm:grid-cols-3 gap-3">

                                {platforms.map((platform) => (
                                    <a
                                        key={platform.name}
                                        href={platform.url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="text-white text-center p-4 rounded-lg font-semibold"
                                        style={{
                                            backgroundColor: platform.color
                                        }}
                                    >
                                        {platform.name}
                                    </a>
                                ))}

                            </div>

                            <div className="grid sm:grid-cols-2 gap-3 mt-4">

                                <button
                                    onClick={shareNative}
                                    className="bg-[#174f4b] text-white p-4 rounded-lg"
                                >
                                    Share / More options
                                </button>

                                <button
                                    onClick={copyLink}
                                    className="border border-[#174f4b] text-[#174f4b] p-4 rounded-lg"
                                >
                                    Copy profile link
                                </button>

                            </div>

                            <div className="mt-6 bg-gray-50 p-4 rounded-lg">

                                <h3 className="font-semibold">
                                    Instagram
                                </h3>

                                <p className="text-sm text-gray-600 mt-2">
                                    Copy your post and profile link, then
                                    open Instagram to share them in your
                                    Story, post caption or bio.
                                </p>

                                <a
                                    href="https://www.instagram.com/"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="inline-block mt-3 text-[#bf5429] font-semibold"
                                >
                                    Open Instagram →
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </>
    );
}
