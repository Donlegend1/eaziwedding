import React from "react";

const VenueLocation = ({ mapSrc }) => {
  return (
    <section className="relative py-16 px-6 bg-white text-gray-900">
      {/* Header */}
      <div className="max-w-3xl mx-auto mb-10 flex items-center justify-between">
        <h2 className="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
          <i className="fas fa-map-marker-alt mr-2 text-pink-500 animate-bounce"></i>
          Venue Location
        </h2> 
      </div>

      {/* Decorative Divider */}
      <div className="text-center mb-6">
        <span className="text-pink-300 text-2xl">📍 💒 💕</span>
      </div>

      {/* Map Embed */}
      <div className="max-w-3xl mx-auto overflow-hidden rounded-2xl shadow-lg border-2 border-pink-100">
        <iframe
          src={mapSrc || "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3172.117681688096!2d-122.0856081846928!3d37.42206597982567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb0a6f0026a1f%3A0xb5a9c0d00e7f6c2d!2sGoogleplex!5e0!3m2!1sen!2sus!4v1676453436259!5m2!1sen!2sus"}
          width="100%"
          height="400"
          style={{ border: 0 }}
          allowFullScreen=""
          loading="lazy"
          referrerPolicy="no-referrer-when-downgrade"
          title="Venue Location Map"
        ></iframe>
      </div>

      {/* Bottom Decorations */}
      <div className="text-center mt-8">
        <span className="text-pink-300 text-2xl">💞 🗺️ 💖</span>
      </div>
    </section>
  );
};

export default VenueLocation;
