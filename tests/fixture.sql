-- Synthetic values in an empty, disposable Joomla database.
SET @category=(SELECT id FROM demo_categories WHERE extension='com_content' AND published=1 ORDER BY id LIMIT 1);
SET @admin=(SELECT id FROM demo_users LIMIT 1);
INSERT INTO demo_content
(id,title,alias,introtext,`fulltext`,state,catid,created,created_by,modified,images,urls,attribs,metadesc,metadata,access,language)
VALUES (101,'Example article','fixture-article','Article body','',1,@category,NOW(),@admin,NOW(),'{}','{}','{}','','{}',1,'*');
INSERT INTO demo_fields
(id,context,title,name,label,type,state,access,language,created_time,created_user_id,modified_time,description,default_value,params,fieldparams)
VALUES (1,'com_content.article','Product','product','Product','text',1,1,'*',NOW(),@admin,NOW(),'','','{"display":0}','{}');
INSERT INTO demo_fields_values (field_id,item_id,value) VALUES (1,'101','FieldValue101');
UPDATE demo_modules SET position='sidebar-right',published=1,access=1,language='*',showtitle=0 WHERE module='mod_bredceasyfields';
DELETE FROM demo_modules_menu WHERE moduleid IN (SELECT id FROM demo_modules WHERE module='mod_bredceasyfields');
INSERT INTO demo_modules_menu (moduleid,menuid) SELECT id,0 FROM demo_modules WHERE module='mod_bredceasyfields';
