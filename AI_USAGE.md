# AI Usage Explanation

## AI Tools Used

* ChatGPT
* Google Gemini API

## Where AI Was Used

### Backend Development

ChatGPT was used to assist in generating Laravel API boilerplate code, validation logic, and controller structure.

### AI Semantic Search

Google Gemini Embedding API was used to generate vector embeddings for note content.

Embeddings were stored in the database and cosine similarity was implemented to perform semantic search based on meaning rather than keyword matching.

### AI Summary Generation

Google Gemini API was integrated to generate summaries of note content. A fallback summarization mechanism was implemented for cases where API quota is unavailable.

### Frontend Planning

ChatGPT was used to generate frontend UI structure and design suggestions.

## Validation Process

All AI-generated code was manually reviewed and tested using Postman.

Validation included:

* CRUD testing
* Search testing
* Pagination testing
* Summary generation testing
* Database verification
* Error handling verification

## Architecture

User Request
→ Laravel API
→ MySQL Database

For Semantic Search:

User Query
→ Gemini Embedding API
→ Query Embedding
→ Cosine Similarity
→ Ranked Results

For Summary:

Note Content
→ Gemini API
→ Generated Summary
→ Database Storage
