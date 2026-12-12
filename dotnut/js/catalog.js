/* =============================================================
   DOT NUT — product catalogue (single source for the shop pages).
   Maps 1:1 to WooCommerce products later: slug, name, categories,
   short/long description, attributes, gallery, cross-sells.
   Prices are "on request" until the client confirms them.
   ============================================================= */
window.DN_CATALOG = (function () {
  "use strict";

  var GF = "Gluten free";
  var PASTE_DESC = [
    "Our pistachio paste is made from one thing only: Iranian pistachios from Kerman. No fillers, no added sugar.",
    "It is built for professional kitchens — gelato and ice cream bases, croissant and pastry fillings, chocolate ganache, pralines and creams. Choose roasted for a deeper, toasty flavour or raw for the brightest green colour."
  ];
  var PASTE_USES = ["Gelato & ice cream", "Pastry fillings", "Chocolate & pralines", "Creams & sauces"];
  var FIG_USES = ["Cheese boards", "Baking & cakes", "Cafés & retail", "Snacking"];

  var list = [
    /* ---------- retail ---------- */
    {
      slug: "pistachio-spread", type: "retail", cat: "Spreads", name: "100% Pistachio Spread",
      short: "Just pistachios. No fillers, nothing fake.",
      chips: ["100% pistachio", "250 g"], size: "250 g", tint: ["#f4effa", "#e6dcf2"], accent: "purple",
      img: "images/cutouts/jar-pistachio-spread.webp", shot: "images/products/retail-pistachio-spread.webp", w: 816, h: 815,
      desc: [
        "One ingredient, done properly. We grind Iranian pistachios from Kerman into a smooth, intensely nutty spread — no added sugar, no fillers, nothing fake.",
        "Spoon it on toast, swirl it through yoghurt or porridge, fold it into cake batter, or eat it straight from the jar. We won’t tell."
      ],
      specs: [["Pistachio", "100%"], ["Added sugar", "None"], ["Net weight", "250 g"], ["Origin", "Iran"], ["Taste", "Pure, nutty, intense"]],
      ingredients: "Pistachios (100%).",
      allergens: "Contains tree nuts (pistachio).",
      uses: ["On toast", "Yoghurt & oats", "Baking", "Straight from the jar"],
      badges: ["No added sugar", "No fillers", "Nothing fake"],
      related: ["sweet-pistachio", "almond-coconut", "slivered-jar"]
    },
    {
      slug: "sweet-pistachio", type: "retail", cat: "Spreads", name: "Sweetened Pistachio Spread",
      short: "Smooth, rich and lightly sweet.",
      chips: ["70% pistachio", "250 g"], size: "250 g", tint: ["#f1f6e4", "#e1ebcb"], accent: "green",
      img: "images/cutouts/jar-sweet-pistachio.webp", shot: "images/products/retail-sweet-pistachio.webp", w: 1048, h: 1032,
      desc: [
        "Our creamy pistachio spread with a gentle sweetness — 70% Iranian pistachio, so the nut always leads.",
        "Perfect on pancakes, crêpes and croissants, as a cake filling, or as a dip for fruit."
      ],
      specs: [["Pistachio", "70%"], ["Added sugar", "Yes"], ["Net weight", "250 g"], ["Origin", "Iran"], ["Taste", "Smooth, rich, lightly sweet"]],
      ingredients: "Pistachios (70%). Full ingredient list on the jar label.",
      allergens: "Contains tree nuts (pistachio).",
      uses: ["Pancakes & crêpes", "Cake filling", "Fruit dip", "Croissants"],
      badges: ["70% pistachio", "Lightly sweet"],
      todo: "ingredients-sweet",
      related: ["pistachio-spread", "almond-coconut", "slivered-jar"]
    },
    {
      slug: "slivered-jar", type: "retail", cat: "Pistachios", name: "Slivered Pistachios",
      short: "Bright green slivers for baking and topping.",
      chips: [], size: "", tint: ["#eaf3ea", "#d6e7d8"], accent: "green",
      img: "images/cutouts/jar-slivered.webp", shot: "images/products/retail-slivered.webp", w: 1051, h: 1038,
      desc: [
        "Early-harvest Iranian pistachios, cut into long, vivid green slivers.",
        "Scatter them over cakes, desserts, rice dishes, salads and smoothie bowls for colour, crunch and that unmistakable pistachio flavour."
      ],
      specs: [["Product", "Slivered pistachio kernels"], ["Net weight", "Coming soon"], ["Origin", "Iran"]],
      ingredients: "Pistachio kernels (100%).",
      allergens: "Contains tree nuts (pistachio).",
      uses: ["Cakes & desserts", "Persian rice", "Salads", "Smoothie bowls"],
      badges: ["100% natural", "Early harvest"],
      todo: "slivered-weight",
      related: ["pistachio-spread", "sweet-pistachio", "slivered"]
    },
    {
      slug: "almond-coconut", type: "retail", cat: "Spreads", name: "Almond & Coconut Spread",
      short: "Crunchy, creamy and seriously good.",
      chips: ["60% almond", "30% coconut", "250 g"], size: "250 g", tint: ["#fbeee5", "#f3d9c8"], accent: "purple",
      img: "images/cutouts/jar-almond-coconut.webp", shot: "images/products/retail-almond-coconut.webp", w: 1010, h: 1033,
      desc: [
        "Roasted almonds meet toasted coconut in a crunchy, creamy spread — 60% almond and 30% coconut.",
        "Great on toast and rice cakes, in smoothies, or as the secret ingredient in your next batch of cookies."
      ],
      specs: [["Almond", "60%"], ["Coconut", "30%"], ["Net weight", "250 g"], ["Texture", "Crunchy"]],
      ingredients: "Almonds (60%), coconut (30%). Full ingredient list on the jar label.",
      allergens: "Contains tree nuts (almond, coconut).",
      uses: ["Toast & rice cakes", "Smoothies", "Cookies", "Snacking"],
      badges: ["60% almond", "30% coconut", "Crunchy"],
      todo: "ingredients-almond",
      related: ["pistachio-spread", "sweet-pistachio", "slivered-jar"]
    },

    /* ---------- wholesale ---------- */
    {
      slug: "paste-case", type: "wholesale", cat: "Pistachio paste", group: "paste", name: "100% Pistachio Paste — Case",
      title: "100% Pistachio Paste", variantLabel: "4 × 4.5 kg case",
      short: "Pure Iranian pistachio paste in a case of four tins. No fillers, no added sugar.",
      chips: ["4 × 4.5 kg", "Case"], size: "18 kg", tint: ["#f2f7e3", "#e2edc8"], accent: "green", roast: true,
      img: "images/cutouts/bulk-paste-tins.webp", shot: "images/products/wholesale-paste-case.webp", w: 1100, h: 490,
      desc: PASTE_DESC,
      specs: [["Pack", "Case of 4 tins"], ["Net weight", "18 kg (4 × 4.5 kg)"], ["Pistachio", "100%"], ["Type", "Roasted or raw"], ["Origin", "Iran"]],
      ingredients: "Pistachios (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: PASTE_USES, badges: ["100% pistachio", "No added sugar", "No fillers"],
      related: ["paste-tin", "bucket-10", "bucket-20"]
    },
    {
      slug: "paste-tin", type: "wholesale", cat: "Pistachio paste", group: "paste", name: "100% Pistachio Paste — Tin",
      title: "100% Pistachio Paste", variantLabel: "4.5 kg tin",
      short: "The same pure paste in a single 4.5 kg tin — ideal for trying it out.",
      chips: ["4.5 kg", "Tin"], size: "4.5 kg", tint: ["#f2f7e3", "#e2edc8"], accent: "green", roast: true,
      img: "images/cutouts/bulk-paste-tin.webp", shot: "images/products/wholesale-paste-tin.webp", w: 721, h: 1100,
      desc: PASTE_DESC,
      specs: [["Pack", "Single tin"], ["Net weight", "4.5 kg"], ["Pistachio", "100%"], ["Type", "Roasted or raw"], ["Origin", "Iran"]],
      ingredients: "Pistachios (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: PASTE_USES, badges: ["100% pistachio", "No added sugar", "No fillers"],
      related: ["paste-case", "bucket-10", "bucket-20"]
    },
    {
      slug: "bucket-10", type: "wholesale", cat: "Pistachio paste", group: "paste", name: "100% Pistachio Paste — 10 kg Bucket",
      title: "100% Pistachio Paste", variantLabel: "10 kg bucket",
      short: "Smooth paste for gelato, fillings and chocolate. 100% pistachio.",
      chips: ["10 kg", "Bucket"], size: "10 kg", tint: ["#fbf4e3", "#f1e5c8"], accent: "green", roast: true,
      img: "images/cutouts/bulk-roasted-pail.webp", shot: "images/products/wholesale-bucket-10.webp", w: 991, h: 1100,
      desc: PASTE_DESC,
      specs: [["Pack", "Bucket"], ["Net weight", "10 kg"], ["Pistachio", "100%"], ["Type", "Roasted or raw"], ["Origin", "Iran"]],
      ingredients: "Pistachios (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: PASTE_USES, badges: ["100% pistachio", "No added sugar", "No fillers"],
      todo: "bucket-10-photo",
      related: ["bucket-20", "paste-case", "paste-tin"]
    },
    {
      slug: "bucket-20", type: "wholesale", cat: "Pistachio paste", group: "paste", name: "100% Pistachio Paste — 20 kg Bucket",
      title: "100% Pistachio Paste", variantLabel: "20 kg bucket",
      short: "Our biggest pack for busy kitchens. 100% pistachio, no added sugar.",
      chips: ["20 kg", "Bucket"], size: "19 kg net", tint: ["#fbf4e3", "#f1e5c8"], accent: "green", roast: true,
      img: "images/cutouts/bulk-roasted-pail.webp", shot: "images/products/wholesale-bucket-20.webp", w: 991, h: 1100,
      desc: PASTE_DESC,
      specs: [["Pack", "Bucket"], ["Net weight", "19 kg"], ["Pistachio", "100%"], ["Type", "Roasted or raw"], ["Origin", "Iran"]],
      ingredients: "Pistachios (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: PASTE_USES, badges: ["100% pistachio", "No added sugar", "No fillers"],
      related: ["bucket-10", "paste-case", "paste-tin"]
    },
    {
      slug: "kernels", type: "wholesale", cat: "Pistachios", name: "Iranian Pistachio Kernels",
      variantLabel: "10 kg carton",
      short: "Whole kernels, hand-selected for colour and flavour.",
      chips: ["10 kg", "Carton"], size: "10 kg", tint: ["#eef4dc", "#dde9bd"], accent: "green", roast: true,
      img: "images/cutouts/bulk-kernels.webp", shot: "images/products/wholesale-kernels.webp", w: 1100, h: 578,
      desc: [
        "Whole Iranian pistachio kernels, hand-selected for their deep green colour and full flavour.",
        "Use them in baking, confectionery, nougat, granola or as a premium topping. Available roasted or raw."
      ],
      specs: [["Pack", "Carton (vacuum bag)"], ["Net weight", "10 kg"], ["Type", "Roasted or raw"], ["Origin", "Iran"]],
      ingredients: "Pistachio kernels (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: ["Baking", "Confectionery & nougat", "Granola", "Toppings"], badges: ["100% natural", "Roasted or raw"],
      related: ["slivered", "paste-case", "parak-figs"]
    },
    {
      slug: "slivered", type: "wholesale", cat: "Pistachios", name: "Slivered Pistachio Strips",
      variantLabel: "9 kg carton",
      short: "100% early-harvest kernels, cut into bright green strips.",
      chips: ["9 kg", "Carton"], size: "9 kg", tint: ["#eaf3ea", "#d6e7d8"], accent: "green",
      img: "images/cutouts/bulk-slivered.webp", shot: "images/products/wholesale-slivered.webp", w: 1100, h: 578,
      desc: [
        "Early-harvest Iranian pistachio kernels, cut into vivid green strips.",
        "The finishing touch for pastries, cakes, gelato, Persian sweets and savoury dishes."
      ],
      specs: [["Pack", "Carton (vacuum bag)"], ["Net weight", "9 kg"], ["Cut", "Slivered strips"], ["Origin", "Iran"]],
      ingredients: "Pistachio kernels (100%).", allergens: "Contains tree nuts (pistachio).",
      uses: ["Pastry finishing", "Gelato", "Persian sweets", "Savoury dishes"], badges: ["Early harvest", "100% natural"],
      related: ["kernels", "slivered-jar", "paste-tin"]
    },
    {
      slug: "parak-figs", type: "wholesale", cat: "Figs", name: "Iranian Parak Figs",
      variantLabel: "7 kg carton",
      short: "Sun-dried Parak figs, naturally sweet. Nothing added.",
      chips: ["7 kg", "Carton", GF], size: "7 kg", tint: ["#f6ece2", "#ead6c2"], accent: "purple",
      img: "images/cutouts/bulk-figs.webp", shot: "images/products/wholesale-parak-figs.webp", w: 1100, h: 551,
      desc: [
        "Sun-dried Iranian Parak figs — soft, naturally sweet and full of flavour.",
        "Nothing added. Ideal for cheese boards, baking, cafés and retail packing."
      ],
      specs: [["Pack", "Carton"], ["Net weight", "7 kg"], ["Dried", "Sun-dried"], ["Origin", "Iran"]],
      ingredients: "Dried figs (100%).", allergens: "See the pack label for allergen information.",
      uses: FIG_USES, badges: ["Sun-dried", "Nothing added", GF],
      related: ["bud-figs", "kernels", "slivered"]
    },
    {
      slug: "bud-figs", type: "wholesale", cat: "Figs", name: "Iranian Bud Figs",
      variantLabel: "8 kg carton",
      short: "Sun-dried bud figs, 100% natural. Nothing added.",
      chips: ["8 kg", "Carton", GF], size: "8 kg", tint: ["#f6ece2", "#ead6c2"], accent: "purple",
      img: "images/cutouts/bulk-bud-figs.webp", shot: "images/products/wholesale-bud-figs.webp", w: 1100, h: 573,
      desc: [
        "Small, whole sun-dried Iranian bud figs with a chewy texture and honeyed sweetness.",
        "100% natural, nothing added — great for snacking, baking and grazing platters."
      ],
      specs: [["Pack", "Carton"], ["Net weight", "8 kg"], ["Dried", "Sun-dried"], ["Origin", "Iran"]],
      ingredients: "Dried figs (100%).", allergens: "See the pack label for allergen information.",
      uses: FIG_USES, badges: ["Sun-dried", "Nothing added", GF],
      related: ["parak-figs", "kernels", "paste-case"]
    }
  ];

  var bySlug = {};
  list.forEach(function (p) { bySlug[p.slug] = p; p.title = p.title || p.name; });

  return {
    all: list,
    get: function (slug) { return bySlug[slug] || null; },
    group: function (g) { return list.filter(function (p) { return p.group === g; }); },
    url: function (slug) { return "product.html?p=" + encodeURIComponent(slug); },
    PHONE: "+61 478 841 767", TEL: "tel:+61478841767", EMAIL: "info@dotnut.com.au"
  };
})();
