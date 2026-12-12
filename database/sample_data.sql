-- Sample tasks for local development (run after registering at least one user)
USE ethioai_lab;

INSERT IGNORE INTO tasks (task_code, title, task_type, language, source_text, reference_text, priority, status, due_date, created_by)
SELECT 'EAI-4110', 'Civic News Text Annotation', 'text_annotation', 'am',
  'የኢትዮጵያ ንግድ ባንክ በአዲስ አበባ ከተማ አዲስ የዲጂታል ክፍያ አገልግሎት በይፋ ጀመረ። ይህ አገልግሎት አነስተኛ ነጋዴዎችን በፍጥነት ለማገልገል ያለመ ነው።',
  'Commercial Bank of Ethiopia officially launched a new digital payment service in Addis Ababa.',
  'high', 'available', '2026-12-20', id
FROM users ORDER BY id ASC LIMIT 1;

INSERT IGNORE INTO tasks (task_code, title, task_type, language, source_text, reference_text, priority, status, due_date, created_by)
SELECT 'EAI-4114', 'Mobile Banking Sentiment Classification', 'sentiment_analysis', 'am',
  'አዲሱ የሞባይል መተግበሪያ በጣም ፈጣን እና ለአጠቃቀም ቀላል ነው፤ በተለይ የክፍያ ሂደቱ አስተማማኝ ሆኗል።',
  'The new mobile application is very fast and easy to use; especially the payment process has become reliable.',
  'medium', 'available', '2026-12-21', id
FROM users ORDER BY id ASC LIMIT 1;

INSERT IGNORE INTO tasks (task_code, title, task_type, language, source_text, reference_text, priority, status, due_date, created_by)
SELECT 'EAI-4092', 'Broadband Expansion NER Tagging', 'named_entity', 'am',
  'ዶክተር አብይ አህመድ እና የኢትዮ ቴሌኮም ልዑካን በፊንፊኔ ታህሳስ 10 ቀን 2026 ተገናኝተው የብሮድባንድ ማስፋፊያ ዕቅዱን ገመገሙ።',
  'Amharic Ge\'ez NER sample with PERSON, ORGANIZATION, LOCATION, and DATE entities.',
  'high', 'available', '2026-12-22', id
FROM users ORDER BY id ASC LIMIT 1;
