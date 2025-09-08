import React, { useState } from "react";
import ReactDOM from "react-dom/client";
import {
    useFlashMessage,
    FlashMessageProvider,
} from "../Alert/FlashMessageContext";



const Gallery = () => {
  const images = [
    "/images/wedding1.jpg",
    "/images/wedding2.jpg",
    "/images/wedding3.jpg",
    "/images/wedding4.jpg",
  ];

  const [showModal, setShowModal] = useState(false);
  const [activeImage, setActiveImage] = useState("");
  const [currentIndex, setCurrentIndex] = useState(0);

  const openModal = (index) => {
    setCurrentIndex(index);
    setActiveImage(images[index]);
    setShowModal(true);
  };

  const next = () => {
    const nextIndex = (currentIndex + 1) % images.length;
    setCurrentIndex(nextIndex);
    setActiveImage(images[nextIndex]);
  };

  const prev = () => {
    const prevIndex = (currentIndex - 1 + images.length) % images.length;
    setCurrentIndex(prevIndex);
    setActiveImage(images[prevIndex]);
  };

  return (
    <section className="relative py-16 px-6 bg-pink-50">
      {/* Header */}
      <div className="max-w-6xl mx-auto flex items-center justify-between mb-10">
        <h2 className="text-3xl font-playfair text-pink-700 font-semibold flex items-center">
          <i className="fas fa-heart mr-2 text-pink-500 animate-pulse"></i>
          Our Love Story in Pictures
        </h2>
        {/* <a
          href="#"
          className="bg-white text-pink-600 px-4 py-2 rounded shadow hover:bg-pink-100 transition"
        >
          <i className="fas fa-edit mr-1"></i> Edit Gallery
        </a> */}
      </div>

      {/* Decorative Divider */}
      <div className="text-center mb-6">
        <span className="text-pink-400 text-2xl">💖 📸 💑 💒 💍</span>
      </div>

      {/* Gallery Grid */}
      <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
        {images.map((image, index) => (
          <div
            key={index}
            onClick={() => openModal(index)}
            className="cursor-pointer rounded-xl overflow-hidden shadow-lg hover:scale-105 transition-transform"
          >
            <img
              src={image}
              alt="Wedding Photo"
              className="w-full h-64 object-cover"
            />
          </div>
        ))}
      </div>

      {/* Modal */}
      {showModal && (
        <div className="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50">
          <div className="relative max-w-5xl mx-auto p-4">
            <img
              src={activeImage}
              className="rounded-lg shadow-xl max-h-[90vh] w-auto"
              alt="Active"
            />

            {/* Close Button */}
            <button
              onClick={() => setShowModal(false)}
              className="absolute top-2 right-2 text-white bg-black/50 hover:bg-black/70 p-2 rounded-full"
            >
              <i className="fas fa-times text-lg"></i>
            </button>

            {/* Navigation */}
            <button
              onClick={prev}
              className="absolute left-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70"
            >
              <i className="fas fa-chevron-left"></i>
            </button>
            <button
              onClick={next}
              className="absolute right-2 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70"
            >
              <i className="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>
      )}

      {/* Bottom Decorations */}
      <div className="text-center mt-10">
        <span className="text-pink-400 text-2xl">🌸 💕 ✨ 🌹 📷</span>
      </div>
    </section>
  );
};

export default Gallery;

if (document.getElementById("wedding-gallery")) {
    const Index = ReactDOM.createRoot(document.getElementById("wedding-gallery"));
    Index.render(
        <React.StrictMode>
            <FlashMessageProvider>
                <Gallery />
            </FlashMessageProvider>
        </React.StrictMode>
    );
}