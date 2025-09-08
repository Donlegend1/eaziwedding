import React, { useState } from "react";

const CoupleSection = () => {

  const bride = {
    name: "Joy Adebayo",
    bio: "A passionate designer who lights up every room. Joy believes in love, laughter, and forever beginnings.",
    image: "/images/bride.jpg",
  };

  const groom = {
    name: "Kunle Adetayo",
    bio: "A devoted engineer who found his perfect match. Kunle is all about loyalty, respect, and joyful adventures together.",
    image: "/images/groom.jpg",
  };

  const timeline = [
    { title: "💌 First Message — March 2021", desc: 'A simple "Hi" on Instagram became the start of everything.' },
    { title: "🎡 First Date — April 2021", desc: "We met at Lekki Conservation Centre and walked the canopy hand-in-hand." },
    { title: "💍 Proposal — December 2023", desc: "Kunle popped the question under the stars in Zanzibar. Joy said yes!" },
  ];

  const hashtag = "#JoyKunle2025";

  return (
    <section className="bg-pink-50 py-16 px-6">
      <div className="max-w-6xl mx-auto space-y-20">
        {/* 💑 Bride & Groom Bios */}
        <div className="bg-white rounded-xl shadow-lg p-8 relative">
          <h2 className="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
            <i className="fas fa-user-friends mr-3 text-pink-500"></i> Meet the Couple
          </h2>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-10 mt-4">
            {[bride, groom].map((person, idx) => (
              <div key={idx}>
                <img
                  src={person.image}
                  className="w-full rounded-lg shadow-md mb-4"
                  alt={person.name}
                />
                <h3 className="text-xl font-semibold text-pink-600">{person.name}</h3>
                <p className="text-gray-700">{person.bio}</p>
              </div>
            ))}
          </div>
        </div>

        {/* 🕰️ Love Story Timeline */}
        <div className="bg-white rounded-xl shadow-lg p-8 relative">
          <h2 className="text-3xl font-playfair text-pink-700 mb-6 flex items-center">
            <i className="fas fa-heartbeat mr-3 text-pink-500"></i> Our Love Story
          </h2>

          <div className="border-l-4 border-pink-300 pl-6 space-y-6">
            {timeline.map((event, idx) => (
              <div key={idx}>
                <h4 className="text-lg font-bold text-pink-600">{event.title}</h4>
                <p className="text-gray-700">{event.desc}</p>
              </div>
            ))}
          </div>
        </div>

        {/* 🔗 Social Media Hashtag */}
        <div className="bg-white rounded-xl shadow-lg p-8 relative text-center">
          <h2 className="text-2xl font-playfair text-pink-700 mb-2">
            <i className="fas fa-hashtag text-pink-500 mr-2"></i> Join the Celebration Online
          </h2>
          <p className="text-xl text-pink-600 mt-4">
            Use our official hashtag to tag your photos:
          </p>
          <h3 className="text-3xl mt-2 font-bold text-gray-800 tracking-wide">{hashtag}</h3>
        </div>
      </div>
    </section>
  );
};

export default CoupleSection;
