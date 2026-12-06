-- Until 2026 the controllers ran htmlspecialchars() on form data BEFORE saving it, so the database
-- contains HTML entities ("L&#039;Arche", "&amp;"...). Data is now stored raw and escaped on output
-- (e() in the views): decode what was stored. &amp; is decoded last so "&amp;lt;" becomes "&lt;" text.
-- (Passwords were hashed from the encoded value: UserController::login() accepts that legacy form once
-- and re-hashes the password.)

UPDATE `user_part` SET
  `nom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `prenom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`prenom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `email` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`email`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&');

UPDATE `user_pro` SET
  `nom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `prenom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`prenom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `nom_entreprise` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nom_entreprise`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `email` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`email`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&');

UPDATE `enfants` SET
  `nom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`nom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `prenom` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`prenom`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `prob_medicaux` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`prob_medicaux`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `allergies` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`allergies`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `personne_1` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`personne_1`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&'),
  `personne_2` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`personne_2`, '&lt;', '<'), '&gt;', '>'), '&quot;', '"'), '&#039;', ''''), '&#39;', ''''), '&amp;', '&');
