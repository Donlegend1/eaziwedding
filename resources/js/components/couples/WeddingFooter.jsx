import React, { useState } from "react";

const WeddingFooter = ({ wedding }) => {
  const [editFooter, setEditFooter] = useState(false);
  
  const coupleNames = (wedding?.groom_name && wedding?.bride_name) 
    ? `${wedding.groom_name} & ${wedding.bride_name}`
    : "Joy & Kunle";
    
  const weddingDate = wedding?.wedding_date 
    ? new Date(wedding.wedding_date).toLocaleDateString("en-US", {
          month: "long",
          day: "numeric",
          year: "numeric",
      })
    : "March 15, 2025";
  const [branding, setBranding] = useState("Built with ❤️ by Eaziwedding");

  const currentUrl = window.location.href;

  return (
    <section className="bg-pink-100 text-gray-800 py-10 px-6">
      <div className="max-w-6xl mx-auto space-y-6 text-center">
        {/* Display Mode */}
        {!editFooter && (
          <div className="space-y-4">
            <h2 className="text-2xl font-semibold font-playfair text-pink-700">{coupleNames}</h2>
            <p className="text-gray-600">{weddingDate}</p>

            {/* Social Share */}
            <div className="flex justify-center items-center space-x-4">
              <span className="text-gray-600">Share the love:</span>
              <a
                href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentUrl)}`}
                target="_blank"
                rel="noopener noreferrer"
                className="text-pink-600 hover:text-pink-800"
              >
                <i className="fab fa-facebook fa-lg"></i>
              </a>
              <a
                href={`https://twitter.com/intent/tweet?url=${encodeURIComponent(currentUrl)}`}
                target="_blank"
                rel="noopener noreferrer"
                className="text-pink-600 hover:text-pink-800"
              >
                <i className="fab fa-twitter fa-lg"></i>
              </a>
              <a
                href={`https://api.whatsapp.com/send?text=${encodeURIComponent(currentUrl)}`}
                target="_blank"
                rel="noopener noreferrer"
                className="text-pink-600 hover:text-pink-800"
              >
                <i className="fab fa-whatsapp fa-lg"></i>
              </a>
            </div>

            {/* Branding */}
            {/* <p className="text-sm text-gray-500">{branding}</p> */}
            
          </div>
        )}

      </div>
    </section>
  );
};

export default WeddingFooter;
