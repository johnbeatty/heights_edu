export default {
  init() {
    var chesterton = [
      'The act of defending any of the cardinal virtues has today all the exhilaration of a vice.',
      'Fallacies do not cease to be fallacies because they become fashions.',
      'An inconvenience is only an adventure wrongly considered; an adventure is an inconvenience rightly considered.',
      'To have a right to do a thing is not at all the same as to be right in doing it.',
      'The comedy of man survives the tragedy of man.',
      'Do not look at the faces in the illustrated papers. Look at the faces in the street.',
    ];
    var newman = [
      'Knowledge is one thing, virtue is another; good sense is not conscience, refinement is not humility, nor is largeness and justness of view faith.',
      'Certainly a liberal education does manifest itself in a courtesy, propriety, and polish of word and action, which is beautiful in itself, and acceptable to others; but it does much more.',
    ];
    var quotes = [
      ['G.K. Chesterton', chesterton],
      ['Blessed John Henry Newman', newman],
    ]
    $(document).ready( function() {
      var i = Math.floor(Math.random() * quotes.length);
      var quote = quotes[i][1][Math.floor(Math.random() * quotes[i][1].length)];
      var author = quotes[i][0];
      var quoteEl = $('#hs-404-quote');
      var authorEl = $('#hs-404-quote-author');
      quoteEl.html(quote);
      authorEl.html('- ' + author);
    });
  },
};
