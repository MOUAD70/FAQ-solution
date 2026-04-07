# What is an FAQ Chatbot?

An FAQ chatbot answers questions by looking up pre-written answers — it doesn't generate anything. Think of it like a search engine for a fixed list of Q&As: the user asks something, the system finds the closest match, and returns the stored answer.

---

## How It Works

1. The user types a question.
2. The system cleans up the input (fixing capitalization, extra spaces, etc.) to make matching more reliable.
3. It searches the database for a question that matches.
4. If a match is found, the stored answer is returned.
5. If nothing matches, it replies with a fallback like *"Sorry, I didn't understand that."*

Adding new questions and answers is just a matter of updating the database — no code changes needed.

---

## Why Use It

- **Fast** — no AI model running in the background, answers come back instantly.
- **Trustworthy** — every answer is written by a human, so there's no risk of the AI making things up.
- **Easy to manage** — updating the knowledge base is as simple as editing a spreadsheet or database record.
- **Works offline** — no external services or internet connection required.

---

## Where It Falls Short

- **Limited scope** — it can only answer questions you've already written answers for.
- **No understanding** — if a user phrases something differently than expected, it may not match.
- **Needs upkeep** — the database has to be manually maintained as things change.
- **No reasoning** — it can't combine facts, make inferences, or handle follow-up questions.

---

## When It's the Right Choice

Use an FAQ chatbot when:

- Your topic is narrow and well-defined (e.g. a single product's support page, admissions info, internal help desk).
- You need full control over what the system says.
- Accuracy matters more than flexibility.
- Running a full AI model isn't practical.

It's *not* the right fit for open-ended conversations or situations where you can't predict what users will ask.