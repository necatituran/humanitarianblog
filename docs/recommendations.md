# HumanitarianBlog - Improvement Recommendations

## 1. Reading Time Estimate
**Priority:** High
Display estimated reading time (e.g., "5 min read") on article cards and single post pages. Academic readers appreciate knowing the time investment before opening an article. Implementation: count words, divide by average reading speed (200-250 wpm), display as a badge near the date.

## 2. Related Articles (Tag-Based)
**Priority:** High
The current related articles section uses category matching. Adding tag-based matching as a secondary criterion would improve relevance. If no category matches are found, fall back to posts sharing the most tags with the current article.

## 3. Newsletter / Email Subscription
**Priority:** High
The newsletter AJAX handler already exists in the codebase. A visible subscription form in the footer or after article content would drive engagement. Consider a weekly digest email summarizing new articles per category.

## 4. Structured Data / Schema Markup
**Priority:** High
Add JSON-LD structured data for `Article`, `Person` (authors), and `Organization` schema types. This improves SEO and enables rich search results (author info, publish date, article preview in Google).

## 5. Table of Contents for Long Articles
**Priority:** Medium
Similar to the existing page TOC feature, add an auto-generated table of contents sidebar for long articles (posts with 3+ headings). This is standard for academic publications and improves navigation.

## 6. Citation / Reference Support
**Priority:** Medium
Add a "Cite this article" button that generates formatted citations in APA, MLA, Chicago, and Harvard styles. Academic readers and researchers frequently need to cite sources. Can be implemented as a JS-only feature parsing post metadata (author, date, title, URL).

## 7. DOI Integration
**Priority:** Medium
Add a custom field for Digital Object Identifier (DOI) on posts. DOIs provide permanent, citable links to articles and are expected in academic publishing. Display the DOI on the article page and include it in structured data.

## 8. ORCID for Authors
**Priority:** Low
Add an ORCID field to user profiles. ORCID is a unique identifier for academic authors. Displaying it on author profiles adds credibility and helps readers find an author's complete publication history.

## 9. PDF Download Improvements
**Priority:** Medium
The current PDF generator exists but could be enhanced with proper academic formatting: header with site logo, article metadata (author, date, DOI), footer with page numbers, and a properly formatted bibliography section if footnotes are present.

## 10. Search Enhancement - Full-Text Indexing
**Priority:** Low
WordPress default search only matches against title and content. Consider adding relevance scoring, synonym matching, or integrating with Elasticsearch/Algolia for better search quality on larger article collections.

## 11. Author Collaboration / Co-Authors
**Priority:** Low
Academic articles often have multiple authors. Add support for co-author attribution by allowing multiple author selections per post. Display all authors on the article page and link to each author's profile.

## 12. Content Versioning / Corrections
**Priority:** Low
Academic integrity requires transparent corrections. Add a visible "Last updated" notice on articles with revision history. When significant edits are made after publication, display a correction notice at the top of the article.

## 13. Accessibility Improvements
**Priority:** Medium
- Add ARIA landmarks to all major page sections
- Ensure all interactive elements have focus indicators
- Add skip-to-content links for keyboard navigation (already implemented)
- Test with screen readers (NVDA/VoiceOver) and fix any issues
- Ensure color contrast ratios meet WCAG AA standards

## 14. Performance Optimization
**Priority:** Medium
- Implement lazy loading for images below the fold (already using `loading="lazy"`)
- Add critical CSS inlining for above-the-fold content
- Consider implementing a service worker for offline reading of previously visited articles
- Minify CSS and JS files for production deployment

## 15. Social Sharing Analytics
**Priority:** Low
Track which articles are shared most and through which channels. This data helps editors understand audience engagement patterns and optimize content strategy.

---

*Generated: January 31, 2026*
