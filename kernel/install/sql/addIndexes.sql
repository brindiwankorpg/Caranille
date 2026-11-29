--
-- Index à ajouter sur une installation de Caranille créée avant l'ajout des index dans ddb.sql
-- À exécuter une seule fois : les nouvelles installations les créent déjà via ddb.sql
--

ALTER TABLE `car_accounts` ADD KEY `accountPseudo` (`accountPseudo`);
ALTER TABLE `car_accounts` ADD KEY `accountEmail` (`accountEmail`);
ALTER TABLE `car_battles` ADD KEY `battleCharacterId` (`battleCharacterId`);
ALTER TABLE `car_battles_invitations_characters` ADD KEY `battleInvitationCharacterCharacterId` (`battleInvitationCharacterCharacterId`);
ALTER TABLE `car_battles_invitations_characters` ADD KEY `battleInvitationCharacterBattleInvitationId` (`battleInvitationCharacterBattleInvitationId`);
ALTER TABLE `car_bestiary` ADD KEY `bestiaryCharacterMonster` (`bestiaryCharacterId`, `bestiaryMonsterId`);
ALTER TABLE `car_characters` ADD KEY `characterAccountId` (`characterAccountId`);
ALTER TABLE `car_characters` ADD KEY `characterName` (`characterName`);
ALTER TABLE `car_chat` ADD KEY `chatCharacterId` (`chatCharacterId`);
ALTER TABLE `car_forgets_passwords` ADD KEY `accountForgetPasswordAccountId` (`accountForgetPasswordAccountId`);
ALTER TABLE `car_inventory` ADD KEY `inventoryCharacterItem` (`inventoryCharacterId`, `inventoryItemId`);
ALTER TABLE `car_market` ADD KEY `marketCharacterId` (`marketCharacterId`);
ALTER TABLE `car_monsters_battles_stats` ADD KEY `monsterBattleStatsMonsterId` (`monsterBattleStatsMonsterId`);
ALTER TABLE `car_monsters_drops` ADD KEY `monsterDropMonsterId` (`monsterDropMonsterId`);
ALTER TABLE `car_notifications` ADD KEY `notificationCharacterRead` (`notificationCharacterId`, `notificationRead`);
ALTER TABLE `car_places_monsters` ADD KEY `placeMonsterPlaceId` (`placeMonsterPlaceId`);
ALTER TABLE `car_places_shops` ADD KEY `placeShopPlaceId` (`placeShopPlaceId`);
ALTER TABLE `car_private_conversation` ADD KEY `privateConversationCharacterOneId` (`privateConversationCharacterOneId`);
ALTER TABLE `car_private_conversation` ADD KEY `privateConversationCharacterTwoId` (`privateConversationCharacterTwoId`);
ALTER TABLE `car_private_conversation_message` ADD KEY `privateConversationMessagePrivateConversationId` (`privateConversationMessagePrivateConversationId`);
ALTER TABLE `car_shops_items` ADD KEY `shopItemShopId` (`shopItemShopId`);
ALTER TABLE `car_trades` ADD KEY `tradeCharacterOneId` (`tradeCharacterOneId`);
ALTER TABLE `car_trades` ADD KEY `tradeCharacterTwoId` (`tradeCharacterTwoId`);
ALTER TABLE `car_trades_items` ADD KEY `tradeItemTradeId` (`tradeItemTradeId`);
ALTER TABLE `car_trades_golds` ADD KEY `tradeGoldTradeId` (`tradeGoldTradeId`);
ALTER TABLE `car_trades_requests` ADD KEY `tradeRequestCharacterOneId` (`tradeRequestCharacterOneId`);
ALTER TABLE `car_trades_requests` ADD KEY `tradeRequestCharacterTwoId` (`tradeRequestCharacterTwoId`);
