<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Product\Business\Product\Touch;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\Product\Business\Product\Status\ProductAbstractStatusCheckerInterface;
use Spryker\Zed\Product\Business\Product\Touch\ProductAbstractTouch;
use Spryker\Zed\Product\Business\Product\Touch\ProductConcreteTouch;
use Spryker\Zed\Product\Dependency\Facade\ProductToTouchInterface;
use Spryker\Zed\Product\Persistence\ProductQueryContainerInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Product
 * @group Business
 * @group Product
 * @group Touch
 * @group ProductTouchDisabledTest
 * Add your own group annotations below this line
 */
class ProductTouchDisabledTest extends Unit
{
    public function testTouchProductAbstractDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductAbstractTouch()->touchProductAbstract(1);
    }

    public function testTouchProductAbstractActiveDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductAbstractTouch()->touchProductAbstractActive(1);
    }

    public function testTouchProductAbstractInactiveDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductAbstractTouch()->touchProductAbstractInactive(1);
    }

    public function testTouchProductAbstractDeletedDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductAbstractTouch()->touchProductAbstractDeleted(1);
    }

    public function testTouchProductConcreteDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductConcreteTouch()->touchProductConcrete(1);
    }

    public function testTouchProductConcreteByTransferDoesNothingWhenTouchIsDisabled(): void
    {
        $this->createProductConcreteTouch()->touchProductConcreteByTransfer(
            (new ProductConcreteTransfer())->setIdProductConcrete(1)->setFkProductAbstract(1)->setIsActive(true),
        );
    }

    protected function createProductAbstractTouch(): ProductAbstractTouch
    {
        return new ProductAbstractTouch(
            $this->createTouchFacadeMock(),
            $this->createProductQueryContainerMock(),
            $this->createStatusCheckerMock(),
        );
    }

    protected function createProductConcreteTouch(): ProductConcreteTouch
    {
        return new ProductConcreteTouch(
            $this->createTouchFacadeMock(),
            $this->createProductQueryContainerMock(),
            $this->createStatusCheckerMock(),
        );
    }

    protected function createTouchFacadeMock(): ProductToTouchInterface
    {
        $touchFacadeMock = $this->createMock(ProductToTouchInterface::class);
        $touchFacadeMock->method('isTouchEnabled')->willReturn(false);
        $touchFacadeMock->expects($this->never())->method('touchActive');
        $touchFacadeMock->expects($this->never())->method('touchInactive');
        $touchFacadeMock->expects($this->never())->method('touchDeleted');

        return $touchFacadeMock;
    }

    protected function createProductQueryContainerMock(): ProductQueryContainerInterface
    {
        $queryContainerMock = $this->createMock(ProductQueryContainerInterface::class);
        $queryContainerMock->expects($this->never())->method('queryProduct');

        return $queryContainerMock;
    }

    protected function createStatusCheckerMock(): ProductAbstractStatusCheckerInterface
    {
        $statusCheckerMock = $this->createMock(ProductAbstractStatusCheckerInterface::class);
        $statusCheckerMock->expects($this->never())->method('isActive');

        return $statusCheckerMock;
    }
}
